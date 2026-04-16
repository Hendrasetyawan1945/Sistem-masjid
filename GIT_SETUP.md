# 🚀 Git Repository Setup Guide

Panduan lengkap untuk setup Git repository untuk Sistem Informasi Masjid.

## 📋 Prerequisites

Pastikan Git sudah terinstall di sistem Anda:
```bash
git --version
```

## 🔧 Setup Git Repository

### 1. Initialize Git Repository
```bash
cd sistem-masjid
git init
```

### 2. Configure Git (jika belum)
```bash
git config --global user.name "Hendra Setyawan"
git config --global user.email "hendrasetyawan1945@gmail.com"
```

### 3. Add All Files
```bash
git add .
```

### 4. Initial Commit
```bash
git commit -m "🎉 Initial commit: Sistem Informasi Masjid v1.0.0

✨ Features:
- Authentication system with role-based access
- Dashboard with real-time analytics
- Imam management (CRUD)
- Kajian management (CRUD) 
- Keuangan management (CRUD)
- Inventaris management (CRUD)
- Beautiful Islamic-themed UI
- Responsive design
- Custom login/register pages

🛠️ Tech Stack:
- Laravel 11
- Tailwind CSS + Alpine.js
- Chart.js for analytics
- SQLite database
- File upload system

📊 Status: 70% complete, production-ready core features"
```

## 🌐 Create Remote Repository

### Option 1: GitHub
1. Buka https://github.com
2. Click "New repository"
3. Repository name: `sistem-informasi-masjid`
4. Description: `🕌 Sistem manajemen masjid digital dengan Laravel 11`
5. Set as Public/Private sesuai kebutuhan
6. Jangan centang "Initialize with README" (karena sudah ada)
7. Click "Create repository"

### Option 2: GitLab
1. Buka https://gitlab.com
2. Click "New project" > "Create blank project"
3. Project name: `sistem-informasi-masjid`
4. Description: `🕌 Sistem manajemen masjid digital dengan Laravel 11`
5. Set visibility level
6. Uncheck "Initialize repository with a README"
7. Click "Create project"

## 🔗 Connect to Remote Repository

### For GitHub:
```bash
git remote add origin https://github.com/YOUR_USERNAME/sistem-informasi-masjid.git
git branch -M main
git push -u origin main
```

### For GitLab:
```bash
git remote add origin https://gitlab.com/YOUR_USERNAME/sistem-informasi-masjid.git
git branch -M main
git push -u origin main
```

## 📁 Repository Structure

Setelah push, repository akan memiliki struktur:

```
sistem-informasi-masjid/
├── README.md                 # Dokumentasi utama
├── CHANGELOG.md             # Log perubahan
├── GIT_SETUP.md            # Panduan setup Git
├── COMPLETION_STATUS.md     # Status penyelesaian
├── AUTHENTICATION_COMPLETE.md # Dokumentasi auth
├── .env.example            # Environment template
├── .gitignore             # Git ignore rules
├── composer.json          # PHP dependencies
├── app/                   # Laravel application
├── database/              # Migrations & seeders
├── resources/             # Views & assets
└── routes/               # Application routes
```

## 🏷️ Git Workflow Recommendations

### Branch Strategy
```bash
# Main branch untuk production
main

# Development branch
git checkout -b develop

# Feature branches
git checkout -b feature/jadwal-sholat
git checkout -b feature/pengumuman-system
git checkout -b feature/public-pages

# Hotfix branches
git checkout -b hotfix/login-bug
```

### Commit Message Convention
```bash
# Format: <type>(<scope>): <description>

# Types:
✨ feat:     # New feature
🐛 fix:      # Bug fix
📚 docs:     # Documentation
💄 style:    # Formatting, missing semicolons, etc
♻️ refactor: # Code refactoring
⚡ perf:     # Performance improvements
✅ test:     # Adding tests
🔧 chore:    # Maintenance tasks

# Examples:
git commit -m "✨ feat(auth): add role-based registration"
git commit -m "🐛 fix(dashboard): resolve chart loading issue"
git commit -m "📚 docs: update README with deployment guide"
git commit -m "💄 style(ui): improve mobile responsiveness"
```

### Useful Git Commands
```bash
# Check status
git status

# View commit history
git log --oneline --graph

# Create and switch to new branch
git checkout -b feature-name

# Switch between branches
git checkout main
git checkout develop

# Merge branch
git checkout main
git merge feature-name

# Push changes
git push origin branch-name

# Pull latest changes
git pull origin main

# Tag a release
git tag -a v1.0.0 -m "Release version 1.0.0"
git push origin v1.0.0
```

## 🔒 Security Best Practices

### .gitignore Important Files
Pastikan file-file berikut tidak di-commit:
```
.env
/vendor/
/node_modules/
/storage/app/public/uploads/
/storage/logs/
.DS_Store
Thumbs.db
```

### Environment Variables
- Jangan commit file `.env`
- Gunakan `.env.example` sebagai template
- Set environment variables di production server

## 📊 Repository Settings

### GitHub Settings
1. **Branch Protection**: Protect main branch
2. **Issues**: Enable untuk bug tracking
3. **Wiki**: Enable untuk dokumentasi extended
4. **Releases**: Gunakan untuk versioning
5. **Actions**: Setup CI/CD jika diperlukan

### Repository Topics (GitHub)
Tambahkan topics untuk discoverability:
- `laravel`
- `php`
- `masjid`
- `islamic`
- `management-system`
- `tailwindcss`
- `mysql`

## 🚀 Next Steps

1. **Push ke repository**
2. **Setup branch protection**
3. **Create first release (v1.0.0)**
4. **Setup issues/project board**
5. **Invite collaborators jika ada**
6. **Setup CI/CD pipeline (optional)**

## 📞 Support

Jika ada masalah dengan Git setup:
- 📧 Email: hendrasetyawan1945@gmail.com
- 📱 Phone: 08995210144

---

**Happy Coding! 🚀**