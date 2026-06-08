"""
Text Cleaning & NLP Preprocessing Module
=========================================
This module handles all text preprocessing using spaCy and NLTK.

Key Functions:
- Remove noise (URLs, emails, special chars)
- Tokenization
- Lowercasing
- Stopword removal
- Lemmatization

This ensures consistent preprocessing for both training and inference.
"""

import re
import spacy
from nltk.corpus import stopwords
from nltk.tokenize import word_tokenize
import nltk

# Download required NLTK data (run once)
try:
    nltk.data.find('tokenizers/punkt')
except LookupError:
    nltk.download('punkt', quiet=True)

try:
    nltk.data.find('corpora/stopwords')
except LookupError:
    nltk.download('stopwords', quiet=True)

try:
    nltk.data.find('tokenizers/punkt_tab')
except LookupError:
    nltk.download('punkt_tab', quiet=True)

# Load spaCy English model
try:
    nlp = spacy.load('en_core_web_sm')
except OSError:
    print("Downloading spaCy model 'en_core_web_sm'...")
    import subprocess
    subprocess.run(['python', '-m', 'spacy', 'download', 'en_core_web_sm'])
    nlp = spacy.load('en_core_web_sm')

# English stopwords
STOP_WORDS = set(stopwords.words('english'))


def remove_urls(text):
    """Remove URLs from text"""
    url_pattern = re.compile(r'https?://\S+|www\.\S+')
    return url_pattern.sub('', text)


def remove_emails(text):
    """Remove email addresses"""
    email_pattern = re.compile(r'\S+@\S+')
    return email_pattern.sub('', text)


def remove_special_characters(text):
    """Remove special characters but keep alphanumeric and spaces"""
    # Keep letters, numbers, spaces, and basic punctuation
    text = re.sub(r'[^a-zA-Z0-9\s\+\#\.]', ' ', text)
    # Remove extra spaces
    text = re.sub(r'\s+', ' ', text)
    return text.strip()


def remove_numbers(text):
    """Remove standalone numbers (but keep alphanumeric like 'C++', 'Python3')"""
    text = re.sub(r'\b\d+\b', '', text)
    return text


def clean_text_basic(text):
    """
    Basic text cleaning pipeline
    
    Steps:
    1. Convert to lowercase
    2. Remove URLs
    3. Remove emails
    4. Remove special characters
    5. Remove standalone numbers
    
    Args:
        text (str): Raw text
        
    Returns:
        str: Cleaned text
    """
    if not isinstance(text, str):
        return ""
    
    text = text.lower()
    text = remove_urls(text)
    text = remove_emails(text)
    text = remove_special_characters(text)
    text = remove_numbers(text)
    
    return text


def tokenize_and_lemmatize(text):
    """
    Advanced NLP preprocessing using spaCy
    
    Steps:
    1. Tokenization
    2. Remove stopwords
    3. Lemmatization (convert words to base form)
    4. Remove very short tokens
    
    Example:
        "I am working on machine learning projects" 
        → ["work", "machine", "learning", "project"]
    
    Args:
        text (str): Cleaned text
        
    Returns:
        list: List of processed tokens
    """
    # Process text with spaCy
    doc = nlp(text)
    
    # Extract lemmatized tokens, remove stopwords and punctuation
    tokens = [
        token.lemma_.lower() 
        for token in doc 
        if not token.is_stop 
        and not token.is_punct 
        and len(token.text) > 2  # Remove very short tokens
        and token.text.lower() not in STOP_WORDS
    ]
    
    return tokens


def preprocess_text(text, return_string=True):
    """
    Complete NLP preprocessing pipeline
    
    This is the MAIN function used throughout the application.
    It combines all cleaning and NLP steps.
    
    Args:
        text (str): Raw input text
        return_string (bool): If True, return string; if False, return list of tokens
        
    Returns:
        str or list: Preprocessed text
        
    Example:
        Input: "I'm working @ Google LLC on ML models!!!"
        Output: "work google llc ml model"
    """
    # Step 1: Basic cleaning
    cleaned = clean_text_basic(text)
    
    # Step 2: Tokenization and lemmatization
    tokens = tokenize_and_lemmatize(cleaned)
    
    # Return format
    if return_string:
        return ' '.join(tokens)
    else:
        return tokens


def extract_entities(text):
    """
    Extract named entities (Organizations, Skills, Technologies)
    
    Uses spaCy's NER (Named Entity Recognition)
    
    Args:
        text (str): Input text
        
    Returns:
        dict: Dictionary of entity types and their values
    """
    doc = nlp(text)
    entities = {
        'organizations': [],
        'persons': [],
        'skills': []
    }
    
    for ent in doc.ents:
        if ent.label_ == 'ORG':
            entities['organizations'].append(ent.text)
        elif ent.label_ == 'PERSON':
            entities['persons'].append(ent.text)
        elif ent.label_ in ['PRODUCT', 'LANGUAGE']:
            entities['skills'].append(ent.text)
    
    return entities


# Test function (for debugging)
if __name__ == "__main__":
    sample_text = """
    I have 5 years of experience in Python, Machine Learning, and Data Science.
    I worked at Google LLC as a Senior Data Scientist. Email: test@example.com
    Visit https://github.com/myprofile for more details!!!
    """
    
    print("Original Text:")
    print(sample_text)
    print("\n" + "="*50 + "\n")
    
    print("Preprocessed Text:")
    print(preprocess_text(sample_text))
    print("\n" + "="*50 + "\n")
    
    print("Tokens:")
    print(preprocess_text(sample_text, return_string=False))


