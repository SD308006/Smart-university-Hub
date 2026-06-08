"""
Dataset-Driven Skill Extraction Module
=======================================
This module builds a skill vocabulary from the training dataset
and uses it to extract skills from new resumes.

Key Features:
- Learns skills from dataset (no hardcoding)
- Uses NLP for contextual matching
- Handles variations (e.g., "ML" = "Machine Learning")
- Extracts multi-word skills (e.g., "Natural Language Processing")

IMPORTANT: This is NOT memorization - it learns patterns!
"""

import re
import pandas as pd
from collections import Counter
from .text_cleaner import preprocess_text, nlp
import numpy as np


class SkillExtractor:
    """
    Builds and uses a skill vocabulary learned from the dataset
    """
    
    def __init__(self):
        self.skill_vocabulary = set()
        self.skill_patterns = []
        self.common_skills = []
        # Skill synonyms and abbreviations mapping
        self.skill_synonyms = self._build_synonym_map()
        # Words to exclude (company names, common words, etc.)
        self.excluded_words = {
            'google', 'microsoft', 'amazon', 'apple', 'facebook', 'meta',
            'ibm', 'oracle', 'adobe', 'salesforce', 'netflix', 'twitter',
            'linkedin', 'github', 'stackoverflow', 'youtube', 'indeed',
            'company', 'inc', 'llc', 'corp', 'ltd', 'technologies',
            'experience', 'work', 'years', 'project', 'team', 'manager',
            'developer', 'engineer', 'analyst', 'consultant', 'intern',
            'university', 'college', 'school', 'degree', 'bachelor', 'master',
            'phd', 'gpa', 'cgpa', 'graduated', 'education', 'certification'
        }
        
    def build_vocabulary_from_dataset(self, dataset_path):
        """
        Build skill vocabulary by learning from the dataset
        
        Process:
        1. Load all resumes from dataset
        2. Extract noun phrases (potential skills)
        3. Filter technical terms
        4. Build normalized skill list
        
        This allows generalization to new resumes that use similar terms.
        
        Args:
            dataset_path (str): Path to the CSV dataset
        """
        print("Building skill vocabulary from dataset...")
        
        try:
            # Load dataset
            df = pd.read_csv(dataset_path, encoding='utf-8')
        except:
            df = pd.read_csv(dataset_path, encoding='latin-1')
        
        print(f"Loaded {len(df)} resumes from dataset")
        
        # Extract all resume texts
        resume_texts = df['Resume'].dropna().astype(str).tolist()
        
        # Collect skills from all resumes
        all_skills = []
        
        for idx, resume in enumerate(resume_texts):
            if idx % 100 == 0:
                print(f"Processing resume {idx}/{len(resume_texts)}")
            
            # Extract noun chunks (potential skills)
            skills = self._extract_noun_chunks(resume)
            all_skills.extend(skills)
        
        # Count frequency of each skill
        skill_counter = Counter(all_skills)
        
        # Filter out non-skills
        filtered_skills = {}
        for skill, count in skill_counter.items():
            skill_lower = skill.lower().strip()
            
            # Skip if too short or too long
            if len(skill_lower) < 3 or len(skill_lower) > 50:
                continue
            
            # Skip excluded words
            if skill_lower in self.excluded_words:
                continue
            
            # Skip if it's just a common word (not technical)
            if (skill_lower in ['the', 'and', 'or', 'of', 'in', 'on', 'at', 'to', 'for', 
                               'with', 'by', 'from', 'as', 'is', 'are', 'was', 'were',
                               'have', 'has', 'had', 'been', 'being', 'be', 'do', 'does',
                               'did', 'will', 'would', 'should', 'could', 'can', 'may',
                               'might', 'must', 'shall', 'this', 'that', 'these', 'those']):
                continue
            
            # Skip skills that are mostly numbers
            if len(re.sub(r'[^\d]', '', skill_lower)) > len(skill_lower) * 0.5:
                continue
            
            filtered_skills[skill_lower] = count
        
        # Keep skills that appear at least 3 times (indicates real skills, not noise)
        MIN_FREQUENCY = 3
        self.skill_vocabulary = {
            skill 
            for skill, count in filtered_skills.items() 
            if count >= MIN_FREQUENCY
        }
        
        # Store most common skills for recommendations
        self.common_skills = [
            skill for skill, count in skill_counter.most_common(500)
        ]
        
        print(f"Built vocabulary with {len(self.skill_vocabulary)} unique skills")
        print(f"Sample skills: {list(self.skill_vocabulary)[:20]}")
        
        # Build regex patterns for efficient matching
        self._build_patterns()
        
        return self.skill_vocabulary
    
    def _extract_noun_chunks(self, text):
        """
        Extract noun phrases that could be skills using spaCy
        
        Examples:
        - "machine learning"
        - "python programming"
        - "data analysis"
        
        Args:
            text (str): Resume text
            
        Returns:
            list: List of potential skills
        """
        # Expand abbreviations first
        expanded_text = self._expand_abbreviations(text)
        
        # Process with spaCy
        doc = nlp(expanded_text.lower())
        
        skills = []
        seen_skills = set()
        
        # Extract noun chunks (multi-word skills)
        for chunk in doc.noun_chunks:
            chunk_text = chunk.text.strip()
            # Filter: length 3-50 chars, contains letters
            if 3 <= len(chunk_text) <= 50 and re.search(r'[a-z]', chunk_text):
                # Clean and normalize the chunk
                cleaned = re.sub(r'[^\w\s\+\#]', ' ', chunk_text)
                cleaned = re.sub(r'\s+', ' ', cleaned).strip()
                normalized = self._normalize_skill_name(cleaned)
                
                # Skip if it's a common non-tech phrase
                if normalized and normalized not in self.excluded_words:
                    # Avoid duplicates
                    if normalized not in seen_skills:
                        skills.append(normalized)
                        seen_skills.add(normalized)
                
                # Also check if cleaned version is different
                if cleaned != normalized and cleaned not in seen_skills:
                    if cleaned not in self.excluded_words:
                        skills.append(cleaned)
                        seen_skills.add(cleaned)
        
        # Also extract single technical tokens
        for token in doc:
            if self._is_technical_term(token.text):
                normalized = self._normalize_skill_name(token.text)
                if normalized and normalized not in seen_skills:
                    skills.append(normalized)
                    seen_skills.add(normalized)
        
        return skills
    
    def _build_synonym_map(self):
        """
        Build synonym and abbreviation mapping for skills
        
        Maps abbreviations and variants to their full forms
        """
        return {
            # Machine Learning & AI
            'ml': 'machine learning',
            'ai': 'artificial intelligence',
            'dl': 'deep learning',
            'nlp': 'natural language processing',
            'cv': 'computer vision',
            'nn': 'neural network',
            'ann': 'artificial neural network',
            'cnn': 'convolutional neural network',
            'rnn': 'recurrent neural network',
            'lstm': 'long short term memory',
            'gan': 'generative adversarial network',
            
            # Web Technologies
            'js': 'javascript',
            'ts': 'typescript',
            'html5': 'html',
            'css3': 'css',
            'dom': 'document object model',
            'api': 'application programming interface',
            'rest': 'representational state transfer',
            'graphql': 'graph query language',
            'soap': 'simple object access protocol',
            'json': 'javascript object notation',
            'xml': 'extensible markup language',
            
            # Databases
            'rdbms': 'relational database management system',
            'nosql': 'not only sql',
            'db': 'database',
            
            # Cloud & DevOps
            'aws': 'amazon web services',
            'gcp': 'google cloud platform',
            'azure': 'microsoft azure',
            'cicd': 'continuous integration continuous deployment',
            'ci/cd': 'continuous integration continuous deployment',
            'devops': 'development operations',
            'iac': 'infrastructure as code',
            'k8s': 'kubernetes',
            'docker': 'docker containerization',
            
            # Programming Languages
            'py': 'python',
            'cpp': 'c++',
            'csharp': 'c#',
            'rb': 'ruby',
            'php': 'hypertext preprocessor',
            'go': 'golang',
            'rust': 'rust programming',
            
            # Frameworks & Libraries
            'reactjs': 'react',
            'vuejs': 'vue',
            'angularjs': 'angular',
            'nodejs': 'node.js',
            'django': 'django framework',
            'flask': 'flask framework',
            'express': 'express.js',
            'spring': 'spring framework',
            
            # Data Science
            'ds': 'data science',
            'da': 'data analysis',
            'dp': 'data processing',
            'etl': 'extract transform load',
            'bi': 'business intelligence',
            'viz': 'data visualization',
            'stats': 'statistics',
            'stat': 'statistics',
            
            # Version Control
            'git': 'git version control',
            'svn': 'subversion',
            
            # Testing
            'qa': 'quality assurance',
            'tdd': 'test driven development',
            'bdd': 'behavior driven development',
            
            # Other
            'os': 'operating system',
            'ui': 'user interface',
            'ux': 'user experience',
            'seo': 'search engine optimization',
            'sem': 'search engine marketing',
            'sass': 'syntactically awesome stylesheets',
            'scss': 'sass cascading style sheets',
            'oop': 'object oriented programming',
            'fp': 'functional programming',
            'dsa': 'data structures algorithms',
            'ds&a': 'data structures algorithms',
            'ds/algo': 'data structures algorithms',
        }
    
    def _expand_abbreviations(self, text):
        """
        Expand abbreviations to their full forms for better matching
        
        Args:
            text (str): Input text
            
        Returns:
            str: Text with abbreviations expanded (both original and expanded forms)
        """
        text_lower = text.lower()
        expanded_parts = [text_lower]  # Keep original
        
        # Find abbreviations in text and add their full forms
        for abbr, full_form in self.skill_synonyms.items():
            # Use word boundaries to match abbreviations
            abbr_pattern = r'\b' + re.escape(abbr) + r'\b'
            if re.search(abbr_pattern, text_lower):
                # Add full form to text
                expanded_parts.append(full_form)
        
        return ' '.join(expanded_parts)
    
    def _normalize_skill_name(self, skill):
        """
        Normalize skill names for better matching
        
        - Remove version numbers (Python3 -> Python, HTML5 -> HTML)
        - Remove dots from extensions (.js -> js)
        - Handle common variations
        
        Args:
            skill (str): Skill name
            
        Returns:
            str: Normalized skill name
        """
        skill = skill.lower().strip()
        
        # Remove version numbers
        skill = re.sub(r'\s*\d+\.?\d*$', '', skill)  # Python3 -> Python
        skill = re.sub(r'^v\d+', '', skill)  # v2.7 -> 
        
        # Remove dots from extensions (.js -> js)
        skill = skill.replace('.js', ' js').replace('.py', ' py')
        skill = skill.replace('.net', ' net').replace('.jsx', ' jsx')
        skill = skill.replace('.tsx', ' tsx')
        
        # Remove trailing dots
        skill = skill.rstrip('.')
        
        # Handle framework variations
        skill = re.sub(r'\s+framework$', '', skill)  # Django Framework -> Django
        skill = re.sub(r'\s+library$', '', skill)  # TensorFlow Library -> TensorFlow
        
        return skill.strip()
    
    def _is_technical_term(self, word):
        """
        Check if a word looks like a technical term/skill
        
        Heuristics:
        - Contains + or # (e.g., C++, C#)
        - Capitalized technical terms (e.g., Python, Java)
        - Acronyms (e.g., ML, NLP, SQL)
        - Excludes common non-tech words
        
        Args:
            word (str): Word to check
            
        Returns:
            bool: True if likely a technical term
        """
        word_lower = word.lower()
        
        # Exclude common non-tech words
        if word_lower in self.excluded_words:
            return False
        
        # Contains special chars used in tech
        if any(c in word for c in ['+', '#']):
            return True
        
        # All caps (acronym) and length 2-5
        if word.isupper() and 2 <= len(word) <= 5:
            return True
        
        # Known tech patterns
        tech_patterns = [
            r'^[A-Z][a-z]+$',  # Capitalized word (Python, Java)
            r'^\w+\d+$',        # Word with number (Python3, ES6)
        ]
        
        for pattern in tech_patterns:
            if re.match(pattern, word):
                return True
        
        return False
    
    def _build_patterns(self):
        """
        Build regex patterns for efficient skill matching
        """
        # Create patterns for exact and partial matching
        self.skill_patterns = []
        
        for skill in self.skill_vocabulary:
            # Escape special regex characters
            escaped = re.escape(skill)
            # Create word boundary pattern
            pattern = r'\b' + escaped + r'\b'
            self.skill_patterns.append((skill, re.compile(pattern, re.IGNORECASE)))
    
    def extract_skills(self, text):
        """
        Extract skills from new text using learned vocabulary
        
        This is where GENERALIZATION happens:
        - Even if exact resume isn't in dataset, we match learned skills
        - Handles variations and contexts
        - Supports synonym/abbreviation matching
        
        Args:
            text (str): Resume or job description text
            
        Returns:
            list: List of matched skills
        """
        # Expand abbreviations in text
        expanded_text = self._expand_abbreviations(text)
        text_lower = expanded_text.lower()
        
        matched_skills = set()
        
        # Match skills using patterns
        for skill, pattern in self.skill_patterns:
            if pattern.search(text_lower):
                matched_skills.add(skill)
        
        # Also check for synonyms and abbreviations
        # If an abbreviation is found, also check for its full form
        for abbr, full_form in self.skill_synonyms.items():
            # Check if abbreviation exists in text
            abbr_pattern = re.compile(r'\b' + re.escape(abbr) + r'\b', re.IGNORECASE)
            if abbr_pattern.search(text):
                # Check if full form exists in vocabulary
                full_form_normalized = self._normalize_skill_name(full_form)
                for skill in self.skill_vocabulary:
                    skill_normalized = self._normalize_skill_name(skill)
                    if (skill_normalized == full_form_normalized or 
                        full_form_normalized in skill or 
                        skill in full_form_normalized):
                        matched_skills.add(skill)
        
        # Normalize all matched skills
        normalized_skills = set()
        for skill in matched_skills:
            normalized = self._normalize_skill_name(skill)
            if normalized:
                normalized_skills.add(normalized)
        
        # Also add original if different
        for skill in matched_skills:
            if skill not in normalized_skills:
                normalized_skills.add(skill)
        
        return sorted(list(normalized_skills))
    
    def _skill_similarity(self, skill1, skill2):
        """
        Check if two skills are similar (handles synonyms and variations)
        
        Args:
            skill1 (str): First skill
            skill2 (str): Second skill
            
        Returns:
            bool: True if skills are similar/equivalent
        """
        s1 = self._normalize_skill_name(skill1).lower()
        s2 = self._normalize_skill_name(skill2).lower()
        
        # Exact match
        if s1 == s2:
            return True
        
        # Check if one contains the other
        if s1 in s2 or s2 in s1:
            return True
        
        # Check synonyms
        if s1 in self.skill_synonyms and self.skill_synonyms[s1] == s2:
            return True
        if s2 in self.skill_synonyms and self.skill_synonyms[s2] == s1:
            return True
        
        # Check if both map to same synonym
        s1_full = self.skill_synonyms.get(s1, s1)
        s2_full = self.skill_synonyms.get(s2, s2)
        if s1_full == s2_full:
            return True
        
        return False
    
    def match_skills(self, resume_text, job_description):
        """
        Match skills between resume and job description with synonym support
        
        Returns:
            dict: {
                'matched': skills in both,
                'missing': skills in JD but not in resume,
                'extra': skills in resume but not in JD
            }
        """
        resume_skills = set(self.extract_skills(resume_text))
        jd_skills = set(self.extract_skills(job_description))
        
        # Find exact matches
        exact_matches = resume_skills & jd_skills
        
        # Find synonym-based matches
        synonym_matches = set()
        resume_remaining = resume_skills - exact_matches
        jd_remaining = jd_skills - exact_matches
        
        for resume_skill in list(resume_remaining):
            for jd_skill in list(jd_remaining):
                if self._skill_similarity(resume_skill, jd_skill):
                    # Add both to matches, using the more common form
                    matched_form = resume_skill if len(resume_skill) > len(jd_skill) else jd_skill
                    synonym_matches.add(matched_form)
                    resume_remaining.discard(resume_skill)
                    jd_remaining.discard(jd_skill)
                    break
        
        # Combine all matches
        all_matched = exact_matches | synonym_matches
        
        # Remaining skills
        missing = jd_skills - all_matched
        extra = resume_skills - all_matched
        
        return {
            'matched': sorted(list(all_matched)),
            'missing': sorted(list(missing)),
            'extra': sorted(list(extra))
        }
    
    def get_top_skills(self, n=50):
        """
        Get most common skills from dataset
        
        Useful for recommendations
        
        Args:
            n (int): Number of top skills to return
            
        Returns:
            list: Top n skills
        """
        return self.common_skills[:n]
    
    def get_skill_recommendations(self, current_skills, target_category=None, n=10):
        """
        Recommend skills based on what's missing
        
        Args:
            current_skills (list): Skills already in resume
            target_category (str): Target job category
            n (int): Number of recommendations
            
        Returns:
            list: Recommended skills to add
        """
        current_skills_set = set([s.lower() for s in current_skills])
        
        # Recommend from common skills not already present
        recommendations = [
            skill for skill in self.common_skills
            if skill not in current_skills_set
        ]
        
        return recommendations[:n]


# Test function
if __name__ == "__main__":
    extractor = SkillExtractor()
    
    # Build vocabulary from dataset
    extractor.build_vocabulary_from_dataset('../dataset/UpdatedResumeDataSet.csv')
    
    # Test extraction on sample text
    sample_resume = """
    I have experience in Python, Machine Learning, and Data Science.
    Skilled in TensorFlow, scikit-learn, and deep learning.
    Proficient in SQL, MongoDB, and data visualization with Matplotlib.
    """
    
    extracted = extractor.extract_skills(sample_resume)
    print(f"\nExtracted Skills: {extracted}")
    
    sample_jd = """
    Looking for a Data Scientist with expertise in Python, R, and Machine Learning.
    Must know SQL, Tableau, and statistical analysis.
    """
    
    match_result = extractor.match_skills(sample_resume, sample_jd)
    print(f"\nMatched Skills: {match_result['matched']}")
    print(f"Missing Skills: {match_result['missing']}")
    print(f"Extra Skills: {match_result['extra']}")


