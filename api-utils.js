// API Utility Functions for Online Examination System
// Base API URL - adjust if your project is in a subdirectory
const API_BASE = './api';

// Helper function to get current user from sessionStorage
function getCurrentUser() {
    const userStr = sessionStorage.getItem('currentUser');
    return userStr ? JSON.parse(userStr) : null;
}

// Helper function to set current user in sessionStorage
function setCurrentUser(user) {
    sessionStorage.setItem('currentUser', JSON.stringify(user));
}

// Helper function to clear current user
function clearCurrentUser() {
    sessionStorage.removeItem('currentUser');
}

// Generic API call function
async function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        }
    };
    
    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(`${API_BASE}/${endpoint}`, options);
        const result = await response.json();
        
        if (!response.ok) {
            throw new Error(result.error || 'API request failed');
        }
        
        return result;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

// User API functions
const UserAPI = {
    async getAll() {
        return await apiCall('users.php');
    },
    
    async getById(id) {
        return await apiCall(`users.php?id=${id}`);
    },
    
    async register(userData) {
        return await apiCall('users.php', 'POST', userData);
    },
    
    async delete(id) {
        return await apiCall(`users.php?id=${id}`, 'DELETE');
    }
};

// Auth API functions
const AuthAPI = {
    async login(email, password, role) {
        return await apiCall('auth.php', 'POST', { email, password, role });
    }
};

// Exam API functions
const ExamAPI = {
    async getAll() {
        return await apiCall('exams.php');
    },
    
    async getById(id) {
        return await apiCall(`exams.php?id=${id}`);
    },
    
    async create(examData) {
        return await apiCall('exams.php', 'POST', examData);
    },
    
    async updateQuestions(examId, questionIds) {
        return await apiCall('exams.php', 'PUT', { exam_id: examId, question_ids: questionIds });
    }
};

// Question API functions
const QuestionAPI = {
    async getAll(subject = null) {
        const url = subject ? `questions.php?subject=${encodeURIComponent(subject)}` : 'questions.php';
        return await apiCall(url);
    },
    
    async create(questionData) {
        return await apiCall('questions.php', 'POST', questionData);
    }
};

// Submission API functions
const SubmissionAPI = {
    async getAll(studentId = null, examId = null) {
        let url = 'submissions.php?';
        if (studentId) url += `student_id=${studentId}&`;
        if (examId) url += `exam_id=${examId}`;
        return await apiCall(url.replace(/[?&]$/, ''));
    },
    
    async submit(examId, studentId, answers) {
        return await apiCall('submissions.php', 'POST', {
            exam_id: examId,
            student_id: studentId,
            answers: answers
        });
    }
};

// Subject API functions
const SubjectAPI = {
    async getAll() {
        return await apiCall('subjects.php');
    },
    
    async create(name) {
        return await apiCall('subjects.php', 'POST', { name });
    }
};

