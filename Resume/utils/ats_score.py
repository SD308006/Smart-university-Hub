"""
ATS (Applicant Tracking System) Compatibility Score
====================================================
Evaluates how well a resume will perform in automated screening systems.

SCORING FACTORS:
1. Skill Coverage (40%) - How many required skills are present
2. Keyword Relevance (30%) - Match with job description keywords
3. Resume Structure (20%) - Format, length, readability
4. Content Quality (10%) - Completeness and detail

This scoring is explainable and data-driven, not arbitrary!
"""

import re
import numpy as np
from .text_cleaner import preprocess_text


class ATSScoreCalculator:
    """
    Calculate ATS compatibility score for resumes
    """
    
    def __init__(self):
        # Standard resume sections that ATS systems look for
        self.key_sections = [
            'experience', 'education', 'skills', 'projects',
            'work', 'employment', 'qualification', 'certification'
        ]
    
    def calculate_ats_score(self, resume_text, job_description, matched_skills, missing_skills):
        """
        Calculate comprehensive ATS score
        
        Args:
            resume_text (str): Resume content
            job_description (str): Job description content
            matched_skills (list): Skills found in both resume and JD
            missing_skills (list): Skills in JD but not in resume
            
        Returns:
            dict: Detailed ATS score breakdown
        """
        # Component scores
        skill_score = self._calculate_skill_coverage(matched_skills, missing_skills)
        keyword_score = self._calculate_keyword_relevance(resume_text, job_description)
        structure_score = self._calculate_structure_score(resume_text)
        content_score = self._calculate_content_quality(resume_text)
        
        # Weighted total score
        total_score = (
            skill_score * 0.40 +      # 40% weight
            keyword_score * 0.30 +     # 30% weight
            structure_score * 0.20 +   # 20% weight
            content_score * 0.10       # 10% weight
        )
        
        # Determine rating
        if total_score >= 80:
            rating = 'Excellent'
            color = 'success'
        elif total_score >= 60:
            rating = 'Good'
            color = 'primary'
        elif total_score >= 40:
            rating = 'Fair'
            color = 'warning'
        else:
            rating = 'Needs Improvement'
            color = 'danger'
        
        return {
            'total_score': round(total_score, 2),
            'rating': rating,
            'color': color,
            'breakdown': {
                'skill_coverage': {
                    'score': round(skill_score, 2),
                    'weight': '40%',
                    'description': 'Percentage of required skills present'
                },
                'keyword_relevance': {
                    'score': round(keyword_score, 2),
                    'weight': '30%',
                    'description': 'Alignment with job description keywords'
                },
                'resume_structure': {
                    'score': round(structure_score, 2),
                    'weight': '20%',
                    'description': 'Format, sections, and readability'
                },
                'content_quality': {
                    'score': round(content_score, 2),
                    'weight': '10%',
                    'description': 'Completeness and detail level'
                }
            },
            'recommendations': self._generate_recommendations(
                skill_score, keyword_score, structure_score, content_score,
                missing_skills
            )
        }
    
    def _calculate_skill_coverage(self, matched_skills, missing_skills):
        """
        Calculate skill coverage score
        
        Score = (matched skills / total required skills) * 100
        
        Args:
            matched_skills (list): Skills present in resume
            missing_skills (list): Skills missing from resume
            
        Returns:
            float: Score 0-100
        """
        total_required = len(matched_skills) + len(missing_skills)
        
        if total_required == 0:
            return 50.0  # Neutral score if no skills specified
        
        coverage = len(matched_skills) / total_required
        return coverage * 100
    
    def _calculate_keyword_relevance(self, resume_text, job_description):
        """
        Calculate keyword relevance score
        
        Measures how well resume keywords match JD keywords
        
        Args:
            resume_text (str): Resume content
            job_description (str): JD content
            
        Returns:
            float: Score 0-100
        """
        # Preprocess both texts
        resume_tokens = set(preprocess_text(resume_text, return_string=False))
        jd_tokens = set(preprocess_text(job_description, return_string=False))
        
        if len(jd_tokens) == 0:
            return 50.0  # Neutral if JD is empty
        
        # Calculate overlap
        matched = resume_tokens & jd_tokens
        coverage = len(matched) / len(jd_tokens)
        
        # Convert to 0-100 scale
        # Full coverage is rare, so we scale it
        score = min(coverage * 150, 100)  # 67% coverage = 100 score
        
        return score
    
    def _calculate_structure_score(self, resume_text):
        """
        Calculate resume structure score
        
        Checks for:
        - Proper length (not too short or too long)
        - Key sections present
        - Good formatting indicators
        
        Args:
            resume_text (str): Resume content
            
        Returns:
            float: Score 0-100
        """
        score = 0
        text_lower = resume_text.lower()
        
        # 1. Length check (30 points)
        word_count = len(resume_text.split())
        if 200 <= word_count <= 1000:
            score += 30
        elif 100 <= word_count < 200 or 1000 < word_count <= 1500:
            score += 20
        else:
            score += 10
        
        # 2. Key sections present (40 points)
        sections_found = sum(1 for section in self.key_sections if section in text_lower)
        section_score = min((sections_found / len(self.key_sections)) * 40, 40)
        score += section_score
        
        # 3. Contact information indicators (15 points)
        has_email = bool(re.search(r'\S+@\S+', resume_text))
        has_phone = bool(re.search(r'\d{3}[-.\s]?\d{3}[-.\s]?\d{4}', resume_text))
        if has_email:
            score += 7.5
        if has_phone:
            score += 7.5
        
        # 4. Bullet points / formatting (15 points)
        has_bullets = bool(re.search(r'[•\*\-]\s', resume_text))
        has_numbers = bool(re.search(r'\d+\s*(years?|months?|projects?)', text_lower))
        if has_bullets:
            score += 7.5
        if has_numbers:
            score += 7.5
        
        return min(score, 100)
    
    def _calculate_content_quality(self, resume_text):
        """
        Calculate content quality score
        
        Checks for:
        - Sufficient detail
        - Action words
        - Quantifiable achievements
        
        Args:
            resume_text (str): Resume content
            
        Returns:
            float: Score 0-100
        """
        score = 0
        text_lower = resume_text.lower()
        
        # 1. Length indicates detail (30 points)
        word_count = len(resume_text.split())
        if word_count >= 300:
            score += 30
        elif word_count >= 150:
            score += 20
        else:
            score += 10
        
        # 2. Action words (40 points)
        action_words = [
            'developed', 'created', 'designed', 'implemented', 'built',
            'managed', 'led', 'improved', 'increased', 'reduced',
            'achieved', 'delivered', 'optimized', 'analyzed', 'established'
        ]
        action_count = sum(1 for word in action_words if word in text_lower)
        action_score = min((action_count / 5) * 40, 40)
        score += action_score
        
        # 3. Quantifiable results (30 points)
        has_percentages = bool(re.search(r'\d+%', resume_text))
        has_numbers = bool(re.search(r'\d+\+?\s*(years?|months?|projects?|users?|customers?)', text_lower))
        has_metrics = bool(re.search(r'(increased|decreased|improved|reduced)\s+\w+\s+by', text_lower))
        
        if has_percentages:
            score += 10
        if has_numbers:
            score += 10
        if has_metrics:
            score += 10
        
        return min(score, 100)
    
    def _generate_recommendations(self, skill_score, keyword_score, structure_score, 
                                   content_score, missing_skills):
        """
        Generate actionable recommendations based on scores
        
        Args:
            skill_score (float): Skill coverage score
            keyword_score (float): Keyword relevance score
            structure_score (float): Structure score
            content_score (float): Content quality score
            missing_skills (list): Skills to add
            
        Returns:
            list: List of recommendation dictionaries
        """
        recommendations = []
        
        # Skill recommendations
        if skill_score < 60:
            if missing_skills:
                top_missing = missing_skills[:5]
                recommendations.append({
                    'priority': 'high',
                    'category': 'Skills',
                    'message': f"Add these critical skills: {', '.join(top_missing)}",
                    'impact': 'High impact on ATS score'
                })
            else:
                recommendations.append({
                    'priority': 'high',
                    'category': 'Skills',
                    'message': "Add more relevant skills from the job description",
                    'impact': 'High impact on ATS score'
                })
        
        # Keyword recommendations
        if keyword_score < 60:
            recommendations.append({
                'priority': 'high',
                'category': 'Keywords',
                'message': "Use more keywords from the job description in your experience and skills sections",
                'impact': 'High impact on ATS score'
            })
        
        # Structure recommendations
        if structure_score < 70:
            recommendations.append({
                'priority': 'medium',
                'category': 'Format',
                'message': "Improve resume structure: add clear sections (Experience, Education, Skills, Projects)",
                'impact': 'Medium impact on ATS score'
            })
        
        # Content recommendations
        if content_score < 60:
            recommendations.append({
                'priority': 'medium',
                'category': 'Content',
                'message': "Use action verbs and quantify achievements (e.g., 'Increased efficiency by 30%')",
                'impact': 'Medium impact on ATS score'
            })
        
        # General recommendations
        if len(recommendations) == 0:
            recommendations.append({
                'priority': 'low',
                'category': 'Optimization',
                'message': "Your resume is well-optimized! Consider tailoring it further for specific roles.",
                'impact': 'Marginal improvement'
            })
        
        return recommendations
    
    def get_detailed_analysis(self, resume_text):
        """
        Get detailed resume analysis without job description
        
        Useful for general resume review
        
        Args:
            resume_text (str): Resume content
            
        Returns:
            dict: Detailed analysis
        """
        structure_score = self._calculate_structure_score(resume_text)
        content_score = self._calculate_content_quality(resume_text)
        
        word_count = len(resume_text.split())
        text_lower = resume_text.lower()
        
        # Detect sections
        sections_found = [s for s in self.key_sections if s in text_lower]
        
        return {
            'word_count': word_count,
            'structure_score': round(structure_score, 2),
            'content_score': round(content_score, 2),
            'sections_found': sections_found,
            'has_contact_info': bool(re.search(r'\S+@\S+', resume_text)),
            'has_quantifiable_results': bool(re.search(r'\d+%', resume_text))
        }


# Test function
if __name__ == "__main__":
    calculator = ATSScoreCalculator()
    
    sample_resume = """
    John Doe
    Email: john@example.com | Phone: 123-456-7890
    
    EXPERIENCE
    Senior Data Scientist - Tech Corp (2020-2023)
    • Developed machine learning models that increased prediction accuracy by 35%
    • Led a team of 5 data scientists on customer churn project
    • Implemented Python-based ETL pipelines processing 10M+ records daily
    
    SKILLS
    Python, Machine Learning, TensorFlow, SQL, Data Visualization
    
    EDUCATION
    M.S. Computer Science - University (2018)
    """
    
    sample_jd = """
    Looking for Senior Data Scientist with Python and Machine Learning expertise.
    Must have experience with TensorFlow, SQL, and data visualization.
    Leadership experience required.
    """
    
    matched = ['python', 'machine learning', 'tensorflow', 'sql', 'data visualization']
    missing = ['leadership', 'statistics']
    
    result = calculator.calculate_ats_score(sample_resume, sample_jd, matched, missing)
    
    print("="*50)
    print("ATS SCORE ANALYSIS")
    print("="*50)
    print(f"Total Score: {result['total_score']}/100")
    print(f"Rating: {result['rating']}")
    print(f"\nBreakdown:")
    for component, details in result['breakdown'].items():
        print(f"  {component}: {details['score']}/100 ({details['weight']})")
    
    print(f"\nRecommendations:")
    for rec in result['recommendations']:
        print(f"  [{rec['priority'].upper()}] {rec['category']}: {rec['message']}")


