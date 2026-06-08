"""
AI-Based Resume Analyzer - Flask Backend
==========================================
This is the main Flask application that ties all components together.

SYSTEM ARCHITECTURE:
1. On startup: Train ML models on dataset
2. On request: Process resume, analyze, return results

Author: CSE Final Year Student
Date: 2026
"""

import os
import io
from flask import Flask, render_template, request, jsonify
from werkzeug.utils import secure_filename
import PyPDF2
import docx

# Import our custom utilities
from utils.text_cleaner import preprocess_text
from utils.skill_extractor import SkillExtractor
from utils.similarity import SimilarityCalculator
from utils.classifier import ResumeClassifier
from utils.ats_score import ATSScoreCalculator

# Initialize Flask app
app = Flask(__name__)
app.config['MAX_CONTENT_LENGTH'] = 16 * 1024 * 1024  # 16MB max file size
app.config['UPLOAD_FOLDER'] = 'uploads'
app.config['SECRET_KEY'] = 'your-secret-key-here-change-in-production'

# Allowed file extensions
ALLOWED_EXTENSIONS = {'pdf', 'docx'}

# Global model instances (loaded on startup)
skill_extractor = None
classifier = None
similarity_calculator = None
ats_calculator = None

# Dataset path
DATASET_PATH = 'dataset/UpdatedResumeDataSet.csv'


def allowed_file(filename):
    """Check if file extension is allowed"""
    return '.' in filename and filename.rsplit('.', 1)[1].lower() in ALLOWED_EXTENSIONS


def extract_text_from_pdf(file_stream):
    """
    Extract text from PDF file
    
    Args:
        file_stream: File stream object
        
    Returns:
        str: Extracted text
    """
    try:
        pdf_reader = PyPDF2.PdfReader(file_stream)
        text = ""
        for page in pdf_reader.pages:
            text += page.extract_text() + "\n"
        return text
    except Exception as e:
        raise ValueError(f"Error reading PDF: {str(e)}")


def extract_text_from_docx(file_stream):
    """
    Extract text from DOCX file
    
    Args:
        file_stream: File stream object
        
    Returns:
        str: Extracted text
    """
    try:
        doc = docx.Document(file_stream)
        text = "\n".join([paragraph.text for paragraph in doc.paragraphs])
        return text
    except Exception as e:
        raise ValueError(f"Error reading DOCX: {str(e)}")


def extract_text_from_file(file):
    """
    Extract text from uploaded file (PDF or DOCX)
    
    Args:
        file: Uploaded file object
        
    Returns:
        str: Extracted text
    """
    filename = secure_filename(file.filename)
    
    # Reset file pointer
    file.seek(0)
    
    if filename.endswith('.pdf'):
        return extract_text_from_pdf(file)
    elif filename.endswith('.docx'):
        return extract_text_from_docx(file)
    else:
        raise ValueError("Unsupported file format")


def initialize_models():
    """
    Initialize and train all ML models on startup
    
    This is where the TRAINING happens!
    Models learn from the dataset once, then can analyze ANY new resume.
    """
    global skill_extractor, classifier, similarity_calculator, ats_calculator
    
    print("\n" + "="*70)
    print("INITIALIZING AI RESUME ANALYZER")
    print("="*70)
    
    # Check if dataset exists
    if not os.path.exists(DATASET_PATH):
        print(f"ERROR: Dataset not found at {DATASET_PATH}")
        print("Please ensure UpdatedResumeDataSet.csv is in the dataset folder!")
        return False
    
    print(f"\n✓ Dataset found: {DATASET_PATH}")
    
    # 1. Initialize Skill Extractor and build vocabulary from dataset
    print("\n[1/4] Building skill vocabulary from dataset...")
    skill_extractor = SkillExtractor()
    skill_extractor.build_vocabulary_from_dataset(DATASET_PATH)
    print(f"✓ Skill vocabulary built: {len(skill_extractor.skill_vocabulary)} unique skills")
    
    # 2. Train Resume Classifier
    print("\n[2/4] Training ML classifier...")
    classifier = ResumeClassifier(model_type='logistic')
    metrics = classifier.train(DATASET_PATH, test_size=0.2)
    print(f"✓ Classifier trained with {metrics['test_accuracy']:.2%} test accuracy")
    
    # 3. Initialize Similarity Calculator
    print("\n[3/4] Initializing similarity calculator...")
    similarity_calculator = SimilarityCalculator()
    print("✓ Similarity calculator ready")
    
    # 4. Initialize ATS Score Calculator
    print("\n[4/4] Initializing ATS score calculator...")
    ats_calculator = ATSScoreCalculator()
    print("✓ ATS calculator ready")
    
    print("\n" + "="*70)
    print("✓ ALL SYSTEMS READY - Application can now analyze resumes!")
    print("="*70 + "\n")
    
    return True


@app.route('/')
def index():
    """API status endpoint"""
    return "Resume Analyzer API is running."


@app.route('/analyzer')
def analyzer():
    """Render full analyzer interface"""
    return render_template('index.html')


@app.route('/analyze', methods=['POST'])
def analyze_resume():
    """
    Main endpoint to analyze resume
    
    Receives:
    - Resume file (PDF/DOCX)
    - Job description text
    
    Returns:
    - Complete analysis results
    """
    try:
        # Validate inputs
        if 'resume' not in request.files:
            return jsonify({'error': 'No resume file uploaded'}), 400
        
        if 'job_description' not in request.form:
            return jsonify({'error': 'No job description provided'}), 400
        
        resume_file = request.files['resume']
        job_description = request.form['job_description']
        
        if resume_file.filename == '':
            return jsonify({'error': 'No file selected'}), 400
        
        if not allowed_file(resume_file.filename):
            return jsonify({'error': 'Invalid file format. Please upload PDF or DOCX'}), 400
        
        if not job_description.strip():
            return jsonify({'error': 'Job description cannot be empty'}), 400
        
        # Extract text from resume
        print(f"\nProcessing resume: {resume_file.filename}")
        resume_text = extract_text_from_file(resume_file)
        
        if not resume_text.strip():
            return jsonify({'error': 'Could not extract text from resume'}), 400
        
        print(f"✓ Extracted {len(resume_text)} characters from resume")
        
        # Perform analysis
        print("Starting analysis...")
        results = perform_analysis(resume_text, job_description)
        
        print("✓ Analysis complete!")
        
        return jsonify(results)
    
    except Exception as e:
        import traceback
        error_details = traceback.format_exc()
        print(f"Error during analysis: {str(e)}")
        print(f"Full traceback:\n{error_details}")
        return jsonify({'error': str(e)}), 500


def perform_analysis(resume_text, job_description):
    """
    Perform complete resume analysis
    
    This is where all the AI magic happens!
    
    Args:
        resume_text (str): Extracted resume text
        job_description (str): Job description text
        
    Returns:
        dict: Complete analysis results
    """
    # 1. Predict Resume Category using ML
    print("  → Predicting category...")
    category_result = classifier.predict(resume_text)
    
    # 2. Extract skills from both resume and JD
    print("  → Extracting skills...")
    skill_match = skill_extractor.match_skills(resume_text, job_description)
    
    # 3. Calculate similarity score
    print("  → Calculating similarity...")
    similarity_result = similarity_calculator.calculate_similarity(resume_text, job_description)
    
    # 4. Calculate ATS score
    print("  → Computing ATS score...")
    ats_result = ats_calculator.calculate_ats_score(
        resume_text,
        job_description,
        skill_match['matched'],
        skill_match['missing']
    )
    
    # 5. Generate recommendations
    print("  → Generating recommendations...")
    recommendations = generate_recommendations(
        skill_match,
        similarity_result,
        ats_result,
        category_result
    )
    
    # Compile results
    results = {
        'category': {
            'predicted': category_result['category'],
            'confidence': round(category_result['confidence'] * 100, 2),
            'all_probabilities': {
                k: round(v * 100, 2) 
                for k, v in category_result['all_probabilities'].items()
            }
        },
        'skills': {
            'matched': skill_match['matched'][:30],  # Top 30
            'missing': skill_match['missing'][:20],   # Top 20
            'extra': skill_match['extra'][:20],       # Top 20
            'match_count': len(skill_match['matched']),
            'missing_count': len(skill_match['missing'])
        },
        'similarity': {
            'score': similarity_result['similarity_score'],
            'strength': similarity_result['match_strength'],
            'explanation': similarity_result['explanation'],
            'common_terms': similarity_result['common_terms'][:15]
        },
        'ats_score': {
            'total': ats_result['total_score'],
            'rating': ats_result['rating'],
            'color': ats_result['color'],
            'breakdown': ats_result['breakdown']
        },
        'recommendations': recommendations
    }
    
    return results


def generate_recommendations(skill_match, similarity_result, ats_result, category_result):
    """
    Generate personalized recommendations
    
    Args:
        skill_match (dict): Skill matching results
        similarity_result (dict): Similarity analysis
        ats_result (dict): ATS score results
        category_result (dict): Category prediction
        
    Returns:
        list: List of recommendations
    """
    recommendations = []
    
    # Add ATS recommendations
    recommendations.extend(ats_result['recommendations'])
    
    # Add skill-specific recommendations
    if len(skill_match['missing']) > 0:
        top_missing = ', '.join(skill_match['missing'][:5])
        recommendations.append({
            'priority': 'high',
            'category': 'Skills Gap',
            'message': f"Consider developing these in-demand skills: {top_missing}",
            'impact': 'Critical for matching this job'
        })
    
    # Similarity-based recommendations
    if similarity_result['similarity_score'] < 50:
        recommendations.append({
            'priority': 'high',
            'category': 'Relevance',
            'message': "Tailor your resume more closely to the job description by using similar terminology",
            'impact': 'High impact on recruiter attention'
        })
    
    # Category confidence recommendation
    if category_result['confidence'] < 0.7:
        recommendations.append({
            'priority': 'medium',
            'category': 'Clarity',
            'message': "Your resume could be more focused on a specific role. Emphasize relevant experience.",
            'impact': 'Helps with targeting right opportunities'
        })
    
    return recommendations


@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    status = {
        'status': 'healthy',
        'models_loaded': all([
            skill_extractor is not None,
            classifier is not None,
            similarity_calculator is not None,
            ats_calculator is not None
        ])
    }
    return jsonify(status)


@app.route('/info', methods=['GET'])
def get_info():
    """Get system information"""
    if classifier and skill_extractor:
        info = {
            'categories': classifier.categories,
            'skill_count': len(skill_extractor.skill_vocabulary),
            'model_type': classifier.model_type,
            'top_skills': skill_extractor.get_top_skills(20)
        }
        return jsonify(info)
    else:
        return jsonify({'error': 'Models not initialized'}), 500


# Error handlers
@app.errorhandler(413)
def file_too_large(e):
    return jsonify({'error': 'File too large. Maximum size is 16MB'}), 413


@app.errorhandler(500)
def internal_error(e):
    return jsonify({'error': 'Internal server error'}), 500


if __name__ == '__main__':
    # Create upload folder if it doesn't exist
    os.makedirs(app.config['UPLOAD_FOLDER'], exist_ok=True)
    
    # Initialize models before starting server
    success = initialize_models()
    
    if not success:
        print("\n❌ ERROR: Failed to initialize models!")
        print("Please check that the dataset file exists and try again.")
        exit(1)
    
    # Start Flask server
    print("\n🚀 Starting Flask server...")
    print("📍 API Status: http://localhost:5001")
    print("📍 Full Interface: http://localhost:5001/analyzer")
    print("\nPress Ctrl+C to stop the server\n")
    
    app.run(debug=True, host='0.0.0.0', port=5001)

