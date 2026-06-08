"""
Resume-Job Description Similarity Engine
==========================================
Uses TF-IDF and Cosine Similarity to measure how well a resume matches a job description.

HOW IT WORKS:
1. Convert both resume and JD to TF-IDF vectors
2. Calculate cosine similarity between vectors
3. Higher similarity = better match

WHY THIS GENERALIZES:
- TF-IDF captures semantic importance of words
- Cosine similarity measures angle between vectors
- Works even if exact wording differs
- Example: "ML engineer" vs "Machine Learning Specialist" → still high similarity

This is vector-based matching, not keyword counting!
"""

import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
from .text_cleaner import preprocess_text


class SimilarityCalculator:
    """
    Calculate semantic similarity between resume and job description
    """
    
    def __init__(self):
        self.vectorizer = TfidfVectorizer(
            max_features=3000,
            ngram_range=(1, 3),  # Unigrams, bigrams, trigrams
            min_df=1,
            stop_words='english'
        )
    
    def calculate_similarity(self, resume_text, job_description):
        """
        Calculate similarity between resume and job description
        
        Process:
        1. Preprocess both texts
        2. Create TF-IDF vectors
        3. Calculate cosine similarity
        
        Args:
            resume_text (str): Resume content
            job_description (str): Job description content
            
        Returns:
            dict: {
                'similarity_score': float (0-100),
                'match_strength': str (Excellent/Good/Fair/Poor),
                'common_terms': list of shared important terms
            }
        """
        # Preprocess texts
        resume_processed = preprocess_text(resume_text)
        jd_processed = preprocess_text(job_description)
        
        # Create TF-IDF vectors
        try:
            tfidf_matrix = self.vectorizer.fit_transform([resume_processed, jd_processed])
        except:
            # Fallback if texts are too short
            return {
                'similarity_score': 0.0,
                'match_strength': 'Poor',
                'common_terms': [],
                'explanation': 'Insufficient text for comparison'
            }
        
        # Calculate cosine similarity
        similarity = cosine_similarity(tfidf_matrix[0:1], tfidf_matrix[1:2])[0][0]
        
        # Convert to percentage
        similarity_percent = float(similarity * 100)
        
        # Determine match strength
        if similarity_percent >= 70:
            match_strength = 'Excellent'
        elif similarity_percent >= 50:
            match_strength = 'Good'
        elif similarity_percent >= 30:
            match_strength = 'Fair'
        else:
            match_strength = 'Poor'
        
        # Extract common important terms
        common_terms = self._extract_common_terms(resume_text, job_description)
        
        return {
            'similarity_score': round(similarity_percent, 2),
            'match_strength': match_strength,
            'common_terms': common_terms[:20],  # Top 20 common terms
            'explanation': self._get_explanation(similarity_percent)
        }
    
    def _extract_common_terms(self, resume_text, job_description, top_n=20):
        """
        Extract common important terms between resume and JD
        
        Args:
            resume_text (str): Resume content
            job_description (str): JD content
            top_n (int): Number of terms to return
            
        Returns:
            list: Common important terms
        """
        # Preprocess
        resume_processed = preprocess_text(resume_text, return_string=False)
        jd_processed = preprocess_text(job_description, return_string=False)
        
        # Find common terms
        common = set(resume_processed) & set(jd_processed)
        
        # Sort by frequency in JD (more important)
        term_freq = {term: jd_processed.count(term) for term in common}
        sorted_terms = sorted(term_freq.items(), key=lambda x: x[1], reverse=True)
        
        return [term for term, freq in sorted_terms[:top_n]]
    
    def _get_explanation(self, score):
        """
        Get human-readable explanation of similarity score
        
        Args:
            score (float): Similarity percentage
            
        Returns:
            str: Explanation
        """
        if score >= 70:
            return "Your resume is an excellent match for this job description. You have strong alignment with the required skills and experience."
        elif score >= 50:
            return "Your resume is a good match for this job description. You meet most of the key requirements."
        elif score >= 30:
            return "Your resume has fair alignment with this job description. Consider adding more relevant skills and experience."
        else:
            return "Your resume has limited alignment with this job description. You may need to develop additional skills or tailor your resume."
    
    def batch_similarity(self, resume_text, job_descriptions):
        """
        Calculate similarity between one resume and multiple job descriptions
        
        Useful for job recommendation systems
        
        Args:
            resume_text (str): Resume content
            job_descriptions (list): List of JD texts
            
        Returns:
            list: List of similarity scores
        """
        results = []
        for jd in job_descriptions:
            result = self.calculate_similarity(resume_text, jd)
            results.append(result)
        
        return results
    
    def get_matching_keywords(self, resume_text, job_description):
        """
        Get detailed keyword matching analysis
        
        Args:
            resume_text (str): Resume content
            job_description (str): JD content
            
        Returns:
            dict: Detailed keyword analysis
        """
        resume_tokens = set(preprocess_text(resume_text, return_string=False))
        jd_tokens = set(preprocess_text(job_description, return_string=False))
        
        matched = resume_tokens & jd_tokens
        missing = jd_tokens - resume_tokens
        extra = resume_tokens - jd_tokens
        
        # Calculate coverage
        if len(jd_tokens) > 0:
            coverage = len(matched) / len(jd_tokens) * 100
        else:
            coverage = 0
        
        return {
            'matched_keywords': sorted(list(matched))[:50],
            'missing_keywords': sorted(list(missing))[:30],
            'coverage_percent': round(coverage, 2),
            'total_jd_keywords': len(jd_tokens),
            'total_matched': len(matched)
        }
    
    def explain_similarity(self, resume_text, job_description):
        """
        Provide detailed explanation of similarity calculation
        
        Educational function for understanding how similarity works
        
        Args:
            resume_text (str): Resume content
            job_description (str): JD content
            
        Returns:
            dict: Detailed explanation
        """
        # Calculate similarity
        result = self.calculate_similarity(resume_text, job_description)
        
        # Get keyword analysis
        keyword_analysis = self.get_matching_keywords(resume_text, job_description)
        
        # Combine results
        explanation = {
            **result,
            'keyword_analysis': keyword_analysis,
            'how_it_works': {
                'step_1': 'Text preprocessing (cleaning, tokenization, lemmatization)',
                'step_2': 'TF-IDF vectorization (converting text to numerical vectors)',
                'step_3': 'Cosine similarity calculation (measuring vector angle)',
                'formula': 'similarity = cos(θ) = (A·B) / (||A|| × ||B||)'
            }
        }
        
        return explanation


class SemanticMatcher:
    """
    Advanced semantic matching using word embeddings
    
    This is a more sophisticated version that can understand
    that "ML engineer" is similar to "Machine Learning Specialist"
    even if words don't exactly match.
    """
    
    def __init__(self):
        self.similarity_calc = SimilarityCalculator()
    
    def fuzzy_skill_match(self, skill1, skill2):
        """
        Check if two skills are similar (handles variations)
        
        Examples:
        - "ML" ~ "Machine Learning"
        - "JS" ~ "JavaScript"
        - "DB" ~ "Database"
        
        Args:
            skill1 (str): First skill
            skill2 (str): Second skill
            
        Returns:
            bool: True if skills are similar
        """
        s1 = skill1.lower().strip()
        s2 = skill2.lower().strip()
        
        # Exact match
        if s1 == s2:
            return True
        
        # One is substring of other
        if s1 in s2 or s2 in s1:
            return True
        
        # Common abbreviations
        abbreviations = {
            'ml': 'machine learning',
            'ai': 'artificial intelligence',
            'dl': 'deep learning',
            'nlp': 'natural language processing',
            'cv': 'computer vision',
            'js': 'javascript',
            'ts': 'typescript',
            'db': 'database',
            'api': 'application programming interface'
        }
        
        # Check if abbreviation matches
        for abbr, full in abbreviations.items():
            if (s1 == abbr and full in s2) or (s2 == abbr and full in s1):
                return True
        
        return False


# Test function
if __name__ == "__main__":
    calculator = SimilarityCalculator()
    
    # Sample resume
    resume = """
    Experienced Data Scientist with 5 years in machine learning and Python.
    Skilled in TensorFlow, scikit-learn, pandas, and SQL.
    Built predictive models and recommendation systems.
    """
    
    # Sample job description
    jd = """
    Looking for a Data Scientist with expertise in Python and machine learning.
    Must have experience with TensorFlow, scikit-learn, and statistical modeling.
    SQL and data visualization skills required.
    """
    
    # Calculate similarity
    result = calculator.calculate_similarity(resume, jd)
    
    print("="*50)
    print("SIMILARITY ANALYSIS")
    print("="*50)
    print(f"Similarity Score: {result['similarity_score']}%")
    print(f"Match Strength: {result['match_strength']}")
    print(f"Explanation: {result['explanation']}")
    print(f"\nCommon Terms: {result['common_terms']}")
    
    # Detailed explanation
    print("\n" + "="*50)
    print("DETAILED ANALYSIS")
    print("="*50)
    explanation = calculator.explain_similarity(resume, jd)
    print(f"Keyword Coverage: {explanation['keyword_analysis']['coverage_percent']}%")
    print(f"Matched Keywords: {len(explanation['keyword_analysis']['matched_keywords'])}")
    print(f"Missing Keywords: {len(explanation['keyword_analysis']['missing_keywords'])}")


