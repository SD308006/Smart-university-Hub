"""
Machine Learning Resume Classifier
===================================
This module trains a classifier on the dataset to predict resume categories.

HOW GENERALIZATION WORKS:
1. Train TF-IDF vectorizer on all resumes → learns word importance patterns
2. Train Logistic Regression on labeled data → learns category patterns
3. When new resume comes → vectorize using TRAINED TF-IDF → predict using TRAINED model

This is TRUE machine learning - the model learns patterns, not memorizes data!

Example:
- Training: Sees "Python, Django, Flask" → classified as "Web Developer"
- Inference: Sees "Python, FastAPI, RESTful APIs" → predicts "Web Developer" (generalized!)
"""

import pandas as pd
import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.naive_bayes import MultinomialNB
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix
import pickle
import os
from .text_cleaner import preprocess_text


class ResumeClassifier:
    """
    ML-based resume category predictor
    """
    
    def __init__(self, model_type='logistic'):
        """
        Initialize classifier
        
        Args:
            model_type (str): 'logistic' or 'naive_bayes'
        """
        self.model_type = model_type
        self.vectorizer = None
        self.classifier = None
        self.categories = []
        self.is_trained = False
        
    def load_and_preprocess_dataset(self, dataset_path):
        """
        Load dataset and preprocess all resumes
        
        Args:
            dataset_path (str): Path to CSV file
            
        Returns:
            tuple: (X, y) - features and labels
        """
        print("Loading dataset...")
        
        try:
            df = pd.read_csv(dataset_path, encoding='utf-8')
        except:
            df = pd.read_csv(dataset_path, encoding='latin-1')
        
        print(f"Loaded {len(df)} resumes")
        print(f"Categories: {df['Category'].unique()}")
        
        # Remove any null values
        df = df.dropna(subset=['Resume', 'Category'])
        
        # Preprocess all resume texts
        print("Preprocessing resumes (this may take a few minutes)...")
        X = []
        for idx, resume in enumerate(df['Resume']):
            if idx % 100 == 0:
                print(f"Processed {idx}/{len(df)} resumes")
            
            # Apply NLP preprocessing
            processed = preprocess_text(resume)
            X.append(processed)
        
        y = df['Category'].values
        self.categories = sorted(df['Category'].unique().tolist())
        
        print(f"\nPreprocessing complete!")
        print(f"Total samples: {len(X)}")
        print(f"Categories: {self.categories}")
        
        return X, y
    
    def train(self, dataset_path, test_size=0.2, random_state=42):
        """
        Train the classifier on the dataset
        
        Steps:
        1. Load and preprocess data
        2. Split into train/test sets
        3. Train TF-IDF vectorizer (learns word importance)
        4. Train classifier (learns category patterns)
        5. Evaluate on test set
        
        Args:
            dataset_path (str): Path to dataset CSV
            test_size (float): Proportion of test data
            random_state (int): Random seed for reproducibility
            
        Returns:
            dict: Training metrics
        """
        # Load and preprocess
        X, y = self.load_and_preprocess_dataset(dataset_path)
        
        # Split data
        X_train, X_test, y_train, y_test = train_test_split(
            X, y, test_size=test_size, random_state=random_state, stratify=y
        )
        
        print(f"\nTraining set: {len(X_train)} samples")
        print(f"Test set: {len(X_test)} samples")
        
        # Train TF-IDF Vectorizer
        print("\nTraining TF-IDF vectorizer...")
        self.vectorizer = TfidfVectorizer(
            max_features=5000,  # Top 5000 important words
            ngram_range=(1, 2),  # Unigrams and bigrams
            min_df=2,  # Word must appear in at least 2 documents
            max_df=0.8  # Ignore words appearing in >80% of documents
        )
        
        X_train_vectorized = self.vectorizer.fit_transform(X_train)
        X_test_vectorized = self.vectorizer.transform(X_test)
        
        print(f"Vocabulary size: {len(self.vectorizer.vocabulary_)}")
        
        # Train Classifier
        print(f"\nTraining {self.model_type} classifier...")
        
        if self.model_type == 'logistic':
            self.classifier = LogisticRegression(
                max_iter=1000,
                random_state=random_state,
                multi_class='multinomial',
                solver='lbfgs'
            )
        else:  # naive_bayes
            self.classifier = MultinomialNB()
        
        self.classifier.fit(X_train_vectorized, y_train)
        
        # Evaluate
        print("\nEvaluating model...")
        train_pred = self.classifier.predict(X_train_vectorized)
        test_pred = self.classifier.predict(X_test_vectorized)
        
        train_accuracy = accuracy_score(y_train, train_pred)
        test_accuracy = accuracy_score(y_test, test_pred)
        
        print(f"\n{'='*50}")
        print(f"TRAINING RESULTS")
        print(f"{'='*50}")
        print(f"Train Accuracy: {train_accuracy:.2%}")
        print(f"Test Accuracy: {test_accuracy:.2%}")
        print(f"\nClassification Report (Test Set):")
        print(classification_report(y_test, test_pred))
        
        self.is_trained = True
        
        return {
            'train_accuracy': train_accuracy,
            'test_accuracy': test_accuracy,
            'train_samples': len(X_train),
            'test_samples': len(X_test),
            'categories': self.categories
        }
    
    def predict(self, resume_text):
        """
        Predict category for a NEW resume
        
        This is where GENERALIZATION happens!
        The model uses patterns learned during training to classify
        resumes it has NEVER seen before.
        
        Args:
            resume_text (str): Raw resume text
            
        Returns:
            dict: {
                'category': predicted category,
                'confidence': confidence score,
                'all_probabilities': probabilities for all categories
            }
        """
        if not self.is_trained:
            raise ValueError("Model not trained! Call train() first.")
        
        # Preprocess the new resume
        processed = preprocess_text(resume_text)
        
        # Vectorize using TRAINED TF-IDF
        vectorized = self.vectorizer.transform([processed])
        
        # Predict using TRAINED classifier
        prediction = self.classifier.predict(vectorized)[0]
        
        # Get confidence scores
        probabilities = self.classifier.predict_proba(vectorized)[0]
        confidence = max(probabilities)
        
        # Create probability dictionary
        prob_dict = {
            category: float(prob) 
            for category, prob in zip(self.categories, probabilities)
        }
        
        return {
            'category': prediction,
            'confidence': float(confidence),
            'all_probabilities': prob_dict
        }
    
    def save_model(self, model_dir='models'):
        """
        Save trained model to disk
        
        Args:
            model_dir (str): Directory to save models
        """
        if not self.is_trained:
            raise ValueError("No trained model to save!")
        
        os.makedirs(model_dir, exist_ok=True)
        
        # Save vectorizer
        with open(os.path.join(model_dir, 'vectorizer.pkl'), 'wb') as f:
            pickle.dump(self.vectorizer, f)
        
        # Save classifier
        with open(os.path.join(model_dir, 'classifier.pkl'), 'wb') as f:
            pickle.dump(self.classifier, f)
        
        # Save categories
        with open(os.path.join(model_dir, 'categories.pkl'), 'wb') as f:
            pickle.dump(self.categories, f)
        
        print(f"Model saved to {model_dir}/")
    
    def load_model(self, model_dir='models'):
        """
        Load trained model from disk
        
        Args:
            model_dir (str): Directory containing saved models
        """
        # Load vectorizer
        with open(os.path.join(model_dir, 'vectorizer.pkl'), 'rb') as f:
            self.vectorizer = pickle.load(f)
        
        # Load classifier
        with open(os.path.join(model_dir, 'classifier.pkl'), 'rb') as f:
            self.classifier = pickle.load(f)
        
        # Load categories
        with open(os.path.join(model_dir, 'categories.pkl'), 'rb') as f:
            self.categories = pickle.load(f)
        
        self.is_trained = True
        print("Model loaded successfully!")


# Test script
if __name__ == "__main__":
    # Initialize classifier
    classifier = ResumeClassifier(model_type='logistic')
    
    # Train on dataset
    metrics = classifier.train('../dataset/UpdatedResumeDataSet.csv')
    
    # Test prediction on new resume
    test_resume = """
    Experienced Python developer with 5 years in machine learning and data science.
    Proficient in TensorFlow, PyTorch, scikit-learn, pandas, and NumPy.
    Built predictive models for customer churn and recommendation systems.
    Strong background in statistical analysis and data visualization.
    """
    
    result = classifier.predict(test_resume)
    print(f"\nTest Prediction:")
    print(f"Category: {result['category']}")
    print(f"Confidence: {result['confidence']:.2%}")
    print(f"\nAll Probabilities:")
    for cat, prob in sorted(result['all_probabilities'].items(), key=lambda x: x[1], reverse=True):
        print(f"  {cat}: {prob:.2%}")


