# GitHub Setup Guide

## Quick Steps to Push to GitHub

### 1. Create GitHub Repository

1. Go to [GitHub.com](https://github.com) and sign in
2. Click the **"+"** icon → **"New repository"**
3. Repository name: `online-examination-system` (or your preferred name)
4. Description: "Online Examination System - PHP/MySQL Web Application"
5. Choose **Public** or **Private**
6. **DO NOT** initialize with README, .gitignore, or license (we already have these)
7. Click **"Create repository"**

### 2. Initialize Git and Push (First Time)

Open **Git Bash** or **Terminal** in your project folder:

```bash
# Navigate to your project directory
cd "C:\Users\HP\.vscode\HTML and CSS files\Online examination"

# Initialize git repository
git init

# Add all files
git add .

# Create first commit
git commit -m "Initial commit: Online Examination System with PHP/MySQL backend"

# Add remote repository (replace YOUR_USERNAME and REPO_NAME)
git remote add origin https://github.com/YOUR_USERNAME/REPO_NAME.git

# Rename branch to main (if needed)
git branch -M main

# Push to GitHub
git push -u origin main
```

### 3. Future Updates

When you make changes:

```bash
# Check what files changed
git status

# Add changed files
git add .

# Commit changes
git commit -m "Description of your changes"

# Push to GitHub
git push
```

## Important Notes

### ⚠️ Security Warning

**DO NOT commit `config.php` with real credentials!**

The `.gitignore` file is set up to exclude `config.php`. Instead:
- ✅ Commit `config.example.php` (template file)
- ❌ Never commit `config.php` with real passwords

### Files to Commit

✅ **Commit these:**
- All HTML files
- CSS files (style.css)
- JavaScript files (script.js, api-utils.js)
- PHP API files (api/*.php)
- Database schema (database.sql)
- README.md, DEPLOYMENT.md
- config.example.php
- .gitignore

❌ **Don't commit:**
- config.php (contains sensitive credentials)
- .vscode/ folder
- Any log files
- Temporary files

### If You Already Committed config.php

If you accidentally committed `config.php`:

```bash
# Remove from git tracking (but keep local file)
git rm --cached config.php

# Commit the removal
git commit -m "Remove config.php from repository"

# Push the change
git push
```

Then update your GitHub repository credentials if needed.

## GitHub Repository Structure

Your repository should look like:

```
online-examination-system/
├── api/
│   ├── auth.php
│   ├── users.php
│   ├── exams.php
│   ├── questions.php
│   ├── submissions.php
│   └── subjects.php
├── Images/
├── icons/
├── *.html (all HTML files)
├── config.example.php
├── config.php (local only, not in repo)
├── database.sql
├── api-utils.js
├── script.js
├── style.css
├── .gitignore
├── README.md
├── DEPLOYMENT.md
└── GITHUB_SETUP.md
```

## Adding GitHub to Your README

Update your README.md to include:

```markdown
## 🚀 Getting Started

### Prerequisites
- XAMPP (Apache, MySQL, PHP)
- Web browser

### Installation
1. Clone the repository:
   ```bash
   git clone https://github.com/YOUR_USERNAME/online-examination-system.git
   ```
2. Follow setup instructions in README.md
```

## Troubleshooting

### Authentication Issues

If you get authentication errors:

1. **Use Personal Access Token:**
   - GitHub Settings → Developer settings → Personal access tokens
   - Generate new token with `repo` permissions
   - Use token as password when pushing

2. **Or use SSH:**
   ```bash
   # Generate SSH key
   ssh-keygen -t ed25519 -C "your_email@example.com"
   
   # Add to GitHub: Settings → SSH and GPG keys
   
   # Change remote URL
   git remote set-url origin git@github.com:YOUR_USERNAME/REPO_NAME.git
   ```

### Large Files

If you have large image files:
- Consider using Git LFS (Large File Storage)
- Or optimize images before committing

## Next Steps After GitHub

1. ✅ Push code to GitHub
2. ✅ Choose hosting service (see DEPLOYMENT.md)
3. ✅ Deploy to production
4. ✅ Update README with live demo link

---

**Need Help?** Check GitHub documentation: https://docs.github.com

