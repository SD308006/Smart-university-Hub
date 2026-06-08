/**
 * AI Resume Analyzer - Frontend JavaScript
 * Handles file upload, form submission, and results display
 */

// DOM Elements
const uploadArea = document.getElementById('uploadArea');
const resumeFile = document.getElementById('resumeFile');
const analyzeForm = document.getElementById('analyzeForm');
const analyzeBtn = document.getElementById('analyzeBtn');
const loadingSection = document.getElementById('loadingSection');
const errorAlert = document.getElementById('errorAlert');
const errorMessage = document.getElementById('errorMessage');
const resultsSection = document.getElementById('resultsSection');
const removeFileBtn = document.getElementById('removeFile');

// File upload handling
uploadArea.addEventListener('click', () => {
    resumeFile.click();
});

// Drag and drop
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#0a58ca';
    uploadArea.style.backgroundColor = '#e7f1ff';
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.style.borderColor = '#0d6efd';
    uploadArea.style.backgroundColor = '#f8f9ff';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#0d6efd';
    uploadArea.style.backgroundColor = '#f8f9ff';
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        resumeFile.files = files;
        displayFileName(files[0]);
    }
});

// File input change
resumeFile.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        displayFileName(e.target.files[0]);
    }
});

// Display file name
function displayFileName(file) {
    const placeholder = uploadArea.querySelector('.upload-placeholder');
    const fileInfo = uploadArea.querySelector('.file-info');
    const fileName = fileInfo.querySelector('.file-name');
    
    placeholder.style.display = 'none';
    fileInfo.style.display = 'block';
    fileName.textContent = file.name;
    
    // Change icon based on file type
    const icon = fileInfo.querySelector('i');
    if (file.name.endsWith('.pdf')) {
        icon.className = 'fas fa-file-pdf fa-2x mb-2';
    } else {
        icon.className = 'fas fa-file-word fa-2x mb-2';
    }
}

// Remove file
removeFileBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    resumeFile.value = '';
    
    const placeholder = uploadArea.querySelector('.upload-placeholder');
    const fileInfo = uploadArea.querySelector('.file-info');
    
    placeholder.style.display = 'block';
    fileInfo.style.display = 'none';
});

// Form submission
analyzeForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    console.log('Analyze button clicked - starting analysis...');
    
    // Validate inputs
    if (!resumeFile.files[0]) {
        showError('Please upload a resume file');
        return;
    }
    
    const jobDescription = document.getElementById('jobDescription').value.trim();
    if (!jobDescription) {
        showError('Please enter a job description');
        return;
    }
    
    // Hide error and results
    hideError();
    resultsSection.style.display = 'none';
    
    // Show loading
    loadingSection.style.display = 'block';
    analyzeBtn.disabled = true;
    
    // Prepare form data
    const formData = new FormData();
    formData.append('resume', resumeFile.files[0]);
    formData.append('job_description', jobDescription);
    
    try {
        // Make API request
        const response = await fetch('/analyze', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.error || 'Analysis failed');
        }
        
        const results = await response.json();
        console.log('Received results from server:', results);
        
        // Display results
        displayResults(results);
        
        // Scroll to results
        setTimeout(() => {
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
        
    } catch (error) {
        console.error('Error details:', error);
        showError(error.message || 'Analysis failed. Check console for details.');
    } finally {
        loadingSection.style.display = 'none';
        analyzeBtn.disabled = false;
    }
});

// Display results
function displayResults(data) {
    console.log('=== DISPLAY RESULTS FUNCTION CALLED ===');
    console.log('Full data received:', JSON.stringify(data, null, 2));
    console.log('resultsSection element:', resultsSection);
    
    // Show results section
    resultsSection.style.display = 'block';
    console.log('Results section display set to block');
    
    // 1. Category Prediction
    console.log('Setting category:', data.category);
    document.getElementById('categoryName').textContent = data.category.predicted;
    document.getElementById('confidencePercent').textContent = data.category.confidence;
    document.getElementById('categoryConfidence').style.width = data.category.confidence + '%';
    console.log('Category set successfully');
    
    // 2. Similarity Score
    document.getElementById('similarityScore').textContent = data.similarity.score + '%';
    const similarityBadge = document.getElementById('similarityBadge');
    similarityBadge.textContent = data.similarity.strength;
    similarityBadge.className = 'badge bg-' + getSimilarityColor(data.similarity.score);
    
    // 3. ATS Score
    document.getElementById('atsScore').textContent = data.ats_score.total + '/100';
    const atsBadge = document.getElementById('atsBadge');
    atsBadge.textContent = data.ats_score.rating;
    atsBadge.className = 'badge bg-' + data.ats_score.color;
    
    // 4. ATS Breakdown
    displayATSBreakdown(data.ats_score.breakdown);
    
    // 7. Recommendations
    displayRecommendations(data.recommendations);
    
    // 8. Similarity Details
    document.getElementById('similarityExplanation').textContent = data.similarity.explanation;
    displayCommonTerms(data.similarity.common_terms);
    
    // Category Probabilities section removed
}

// Display skills
function displaySkills(skills) {
    // Matched skills
    const matchedContainer = document.getElementById('matchedSkills');
    document.getElementById('matchedBadge').textContent = skills.match_count;
    matchedContainer.innerHTML = '';
    
    if (skills.matched.length > 0) {
        skills.matched.forEach(skill => {
            const badge = createSkillBadge(skill, 'matched');
            matchedContainer.appendChild(badge);
        });
    } else {
        matchedContainer.innerHTML = '<p class="text-muted">No matching skills found</p>';
    }
    
    // Missing skills
    const missingContainer = document.getElementById('missingSkills');
    document.getElementById('missingBadge').textContent = skills.missing_count;
    missingContainer.innerHTML = '';
    
    if (skills.missing.length > 0) {
        skills.missing.forEach(skill => {
            const badge = createSkillBadge(skill, 'missing');
            missingContainer.appendChild(badge);
        });
    } else {
        missingContainer.innerHTML = '<p class="text-muted">No missing skills</p>';
    }
    
    // Extra skills
    const extraContainer = document.getElementById('extraSkills');
    document.getElementById('extraBadge').textContent = skills.extra.length;
    extraContainer.innerHTML = '';
    
    if (skills.extra.length > 0) {
        skills.extra.forEach(skill => {
            const badge = createSkillBadge(skill, 'extra');
            extraContainer.appendChild(badge);
        });
    } else {
        extraContainer.innerHTML = '<p class="text-muted">No additional skills</p>';
    }
}

// Create skill badge
function createSkillBadge(skill, type) {
    const badge = document.createElement('span');
    badge.className = `skill-badge ${type}`;
    badge.textContent = skill;
    return badge;
}

// Display ATS breakdown
function displayATSBreakdown(breakdown) {
    const container = document.getElementById('atsBreakdown');
    container.innerHTML = '';
    
    for (const [key, data] of Object.entries(breakdown)) {
        const component = document.createElement('div');
        component.className = 'ats-component';
        
        const color = getScoreColor(data.score);
        
        component.innerHTML = `
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-bold">${formatComponentName(key)}</span>
                <span class="badge bg-${color}">${data.score}/100</span>
            </div>
            <div class="progress">
                <div class="progress-bar bg-${color}" role="progressbar" 
                     style="width: ${data.score}%">
                    ${data.weight}
                </div>
            </div>
            <small class="text-muted">${data.description}</small>
        `;
        
        container.appendChild(component);
    }
}

// Display recommendations
function displayRecommendations(recommendations) {
    const container = document.getElementById('recommendations');
    container.innerHTML = '';
    
    if (recommendations.length === 0) {
        container.innerHTML = '<p class="text-muted">No recommendations - your resume looks great!</p>';
        return;
    }
    
    recommendations.forEach(rec => {
        const item = document.createElement('div');
        item.className = `recommendation-item ${rec.priority}`;
        
        const icon = getPriorityIcon(rec.priority);
        
        item.innerHTML = `
            <h6>
                <i class="fas ${icon}"></i> ${rec.category}
                <span class="badge bg-secondary float-end">${rec.priority.toUpperCase()}</span>
            </h6>
            <p>${rec.message}</p>
            <small class="text-muted"><i class="fas fa-info-circle"></i> ${rec.impact}</small>
        `;
        
        container.appendChild(item);
    });
}

// Display common terms
function displayCommonTerms(terms) {
    const container = document.getElementById('commonTerms');
    container.innerHTML = '';
    
    if (terms.length === 0) {
        container.innerHTML = '<p class="text-muted">No common terms found</p>';
        return;
    }
    
    terms.forEach(term => {
        const badge = document.createElement('span');
        badge.className = 'skill-badge common';
        badge.textContent = term;
        container.appendChild(badge);
    });
}

// Display category probabilities
function displayCategoryProbabilities(probabilities) {
    const container = document.getElementById('categoryProbabilities');
    container.innerHTML = '';
    
    // Sort by probability descending
    const sorted = Object.entries(probabilities).sort((a, b) => b[1] - a[1]);
    
    sorted.forEach(([category, prob]) => {
        const item = document.createElement('div');
        item.className = 'category-prob-item';
        
        const color = prob >= 50 ? 'success' : (prob >= 20 ? 'primary' : 'secondary');
        
        item.innerHTML = `
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-bold">${category}</span>
                <span class="badge bg-${color}">${prob}%</span>
            </div>
            <div class="progress">
                <div class="progress-bar bg-${color}" role="progressbar" 
                     style="width: ${prob}%">
                </div>
            </div>
        `;
        
        container.appendChild(item);
    });
}

// Utility functions
function showError(message) {
    errorMessage.textContent = message;
    errorAlert.style.display = 'block';
    errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function hideError() {
    errorAlert.style.display = 'none';
}

function getSimilarityColor(score) {
    if (score >= 70) return 'success';
    if (score >= 50) return 'primary';
    if (score >= 30) return 'warning';
    return 'danger';
}

function getScoreColor(score) {
    if (score >= 80) return 'success';
    if (score >= 60) return 'primary';
    if (score >= 40) return 'warning';
    return 'danger';
}

function formatComponentName(key) {
    return key.split('_').map(word => 
        word.charAt(0).toUpperCase() + word.slice(1)
    ).join(' ');
}

function getPriorityIcon(priority) {
    const icons = {
        'high': 'fa-exclamation-circle',
        'medium': 'fa-info-circle',
        'low': 'fa-check-circle'
    };
    return icons[priority] || 'fa-info-circle';
}

// Initialize
console.log('AI Resume Analyzer - Frontend Loaded');
console.log('Ready to analyze resumes!');

