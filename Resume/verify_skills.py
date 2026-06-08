"""
Skill Extraction Verification Script
====================================
Use this to debug and verify if skills are being extracted correctly
"""
import sys
import os

# Add parent directory to path
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from utils.skill_extractor import SkillExtractor

def verify_extraction(resume_text, job_description_text):
    """
    Verify skill extraction step by step
    
    Args:
        resume_text: Your resume text
        job_description_text: Job description text
    """
    print("="*70)
    print("SKILL EXTRACTION VERIFICATION")
    print("="*70)
    
    # Initialize extractor
    print("\n[1] Loading skill extractor...")
    extractor = SkillExtractor()
    
    # Build vocabulary
    dataset_path = 'dataset/UpdatedResumeDataSet.csv'
    if not os.path.exists(dataset_path):
        print(f"ERROR: Dataset not found at {dataset_path}")
        return
    
    print(f"[2] Building skill vocabulary from dataset...")
    extractor.build_vocabulary_from_dataset(dataset_path)
    print(f"✓ Vocabulary size: {len(extractor.skill_vocabulary)} skills")
    
    # Extract skills from resume
    print(f"\n[3] Extracting skills from RESUME...")
    resume_skills = extractor.extract_skills(resume_text)
    print(f"✓ Found {len(resume_skills)} skills in resume:")
    for i, skill in enumerate(resume_skills[:50], 1):  # Show first 50
        print(f"   {i}. {skill}")
    if len(resume_skills) > 50:
        print(f"   ... and {len(resume_skills) - 50} more")
    
    # Extract skills from job description
    print(f"\n[4] Extracting skills from JOB DESCRIPTION...")
    jd_skills = extractor.extract_skills(job_description_text)
    print(f"✓ Found {len(jd_skills)} skills in job description:")
    for i, skill in enumerate(jd_skills[:50], 1):  # Show first 50
        print(f"   {i}. {skill}")
    if len(jd_skills) > 50:
        print(f"   ... and {len(jd_skills) - 50} more")
    
    # Match skills
    print(f"\n[5] Matching skills...")
    result = extractor.match_skills(resume_text, job_description_text)
    
    print(f"\n" + "="*70)
    print("RESULTS:")
    print("="*70)
    
    print(f"\n✅ MATCHED SKILLS ({len(result['matched'])}):")
    print("   Skills present in BOTH resume and job description")
    for skill in result['matched']:
        print(f"   ✓ {skill}")
    if not result['matched']:
        print("   (None)")
    
    print(f"\n❌ MISSING SKILLS ({len(result['missing'])}):")
    print("   Skills in job description but NOT in resume")
    for skill in result['missing']:
        print(f"   ✗ {skill}")
    if not result['missing']:
        print("   (None)")
    
    print(f"\n➕ EXTRA SKILLS ({len(result['extra'])}):")
    print("   Skills in resume but NOT in job description")
    for skill in result['extra']:
        print(f"   + {skill}")
    if not result['extra']:
        print("   (None)")
    
    print(f"\n" + "="*70)
    print("VERIFICATION CHECKLIST:")
    print("="*70)
    print("""
    MANUALLY VERIFY:
    
    1. Check MATCHED SKILLS:
       □ Are these skills actually in your resume?
       □ Are these skills actually in the job description?
       □ Any skills that should match but don't?
    
    2. Check MISSING SKILLS:
       □ Are these skills actually required in the job description?
       □ Are any of these already in your resume (false negatives)?
       □ Are there synonyms being missed? (e.g., "ML" vs "Machine Learning")
    
    3. Check EXTRA SKILLS:
       □ Are these skills actually in your resume?
       □ Should any of these be in job description too?
    
    4. Check for COMMON ISSUES:
       □ Multi-word skills split incorrectly?
       □ Synonyms not matched? (Python vs python vs Python3)
       □ Skills not in vocabulary? (new/rare skills won't be detected)
       □ Formatting issues? (bullet points, headers, etc.)
    """)
    
    return result


if __name__ == "__main__":
    # Example usage - replace with your actual text
    sample_resume = """
    John Doe
    Software Developer
    
    Skills:
    - Python, JavaScript, React
    - Machine Learning, Data Science
    - SQL, MongoDB
    - Git, Docker
    
    Experience:
    Worked on Python projects using Machine Learning algorithms.
    Built web applications with React and JavaScript.
    """
    
    sample_jd = """
    Software Developer Position
    
    Required Skills:
    - Python programming
    - JavaScript and React
    - Machine Learning experience
    - Database knowledge (SQL)
    - Version control (Git)
    
    Preferred:
    - Docker
    - Cloud platforms (AWS)
    """
    
    print("Using SAMPLE data for demonstration")
    print("Replace with your actual resume and job description text\n")
    
    result = verify_extraction(sample_resume, sample_jd)
    
    print("\n" + "="*70)
    print("To use with YOUR data:")
    print("="*70)
    print("""
    1. Open this file (verify_skills.py)
    2. Replace sample_resume with your actual resume text
    3. Replace sample_jd with the actual job description text
    4. Run: python verify_skills.py
    5. Compare the results with what the web interface shows
    """)

