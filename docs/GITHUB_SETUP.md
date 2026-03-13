# GitHub Repository Setup Guide

## Initialize Git Repository

```bash
# Navigate to project folder
cd F:\reach\digital-frame-store

# Initialize Git repository
git init

# Add all files
git add .

# Create first commit
git commit -m "Initial commit: Digital Frame Store v1.0"

# Add remote repository (replace with your GitHub URL)
git remote add origin https://github.com/yourusername/digital-frame-store.git

# Push to GitHub
git branch -M main
git push -u origin main
```

## GitHub Repository Setup Steps

### 1. Create Repository on GitHub
1. Go to github.com
2. Click "New Repository"
3. Name: `digital-frame-store`
4. Description: "E-commerce platform for digital photo frame business"
5. Visibility: Public or Private
6. **Do NOT** initialize with README (we already have one)
7. Click "Create repository"

### 2. Connect Local Repository
```bash
cd F:\reach\digital-frame-store
git init
git add .
git commit -m "Initial commit: Digital Frame Store e-commerce platform"
git branch -M main
git remote add origin https://github.com/yourusername/digital-frame-store.git
git push -u origin main
```

### 3. Add .gitignore
Already included! This file excludes:
- Config files with passwords
- Database backups
- Log files
- Cache files
- Uploads
- Vendor dependencies

### 4. Recommended GitHub Settings

#### Repository Topics
Add these topics to your repository:
- `ecommerce`
- `php`
- `mysql`
- `online-store`
- `digital-frames`
- `canada`
- `shopping-cart`

#### Branch Protection
1. Go to Settings > Branches
2. Add branch protection rule for `main`
3. Enable: "Require pull request reviews"

#### GitHub Pages (Optional)
For demo/documentation site:
1. Go to Settings > Pages
2. Source: Deploy from branch
3. Branch: main /docs folder

---

## Making Updates

### Regular Workflow
```bash
# Make changes to files
# ...

# Check status
git status

# Add changed files
git add .

# Commit with message
git commit -m "Description of changes"

# Push to GitHub
git push origin main
```

### Version Tags
```bash
# Tag a release
git tag -a v1.0.0 -m "Version 1.0.0 - Initial Release"
git push origin --tags

# Future releases
git tag -a v1.1.0 -m "Version 1.1.0 - Added features"
git push origin --tags
```

---

## Repository Structure

```
digital-frame-store/
├── README.md                 # Main documentation
├── LICENSE                   # MIT License
├── .gitignore               # Git ignore rules
├── database.sql             # Database schema
├── config/
│   └── config.example.php   # Configuration template
├── scripts/
│   ├── install.sh           # Automated installer
│   ├── migrate.php          # Database migration
│   ├── backup.php           # Database backup
│   ├── clear-cache.php      # Cache cleaner
│   ├── create-admin.php     # Admin user creator
│   └── security-audit.php   # Security checker
├── docs/
│   ├── DEPLOYMENT.md        # Deployment guide
│   └── QUICK_REFERENCE.md   # Command reference
├── logs/                    # Log files (excluded from git)
├── backup/                  # Backups (excluded from git)
├── public/                  # Web root
│   ├── uploads/            # Product images (excluded)
│   ├── assets/
│   ├── css/
│   └── js/
└── templates/               # HTML templates
```

---

## GitHub Features to Enable

### 1. Issues
- Enable GitHub Issues for bug tracking
- Create issue templates for:
  - Bug reports
  - Feature requests
  - Installation help

### 2. Projects (Kanban Board)
Create project boards for:
- To Do
- In Progress
- Testing
- Done

### 3. Actions (CI/CD)
Create `.github/workflows/deploy.yml` for automated deployment:
```yaml
name: Deploy
on:
  push:
    branches: [main]
jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Deploy to server
        uses: easingthemes/ssh-deploy@v2
        with:
          SSH_PRIVATE_KEY: ${{ secrets.SSH_KEY }}
          REMOTE_HOST: your-server.com
          REMOTE_USER: www-data
          TARGET: /var/www/html/digital-frame-store
```

### 4. Releases
Use GitHub Releases for versioned releases:
1. Go to Releases > Create new release
2. Tag version: v1.0.0
3. Add release notes
4. Attach installation files

---

## Security Best Practices

### 1. Secrets Management
Never commit these to Git:
- Database passwords
- API keys (Stripe, PayPal)
- SMTP credentials
- Encryption keys

Use GitHub Secrets for CI/CD:
```bash
# Add secrets in GitHub Settings > Secrets > Actions
gh secret set STRIPE_SECRET_KEY --body="sk_live_xxx"
gh secret set DB_PASSWORD --body="secure-password"
```

### 2. Code Review
- Require pull request reviews before merging
- Enable branch protection
- Use status checks

### 3. Dependency Updates
Enable Dependabot for automatic security updates:
```yaml
# .github/dependabot.yml
version: 2
updates:
  - package-ecosystem: "composer"
    directory: "/"
    schedule:
      interval: "weekly"
```

---

## Collaboration

### Adding Collaborators
1. Go to Settings > Manage access
2. Click "Invite a collaborator"
3. Enter GitHub username

### Forking Workflow
For open source contributions:
1. Users fork the repository
2. Create feature branch
3. Make changes
4. Submit pull request

---

## Documentation

### README Badges
Add these to your README.md:
```markdown
![Version](https://img.shields.io/badge/version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue)
![License](https://img.shields.io/badge/license-MIT-green)
![Issues](https://img.shields.io/github/issues/yourusername/digital-frame-store)
```

### Changelog
Keep a CHANGELOG.md file:
```markdown
# Changelog

## [1.0.0] - 2026-03-13
### Added
- Initial release
- Complete e-commerce functionality
- Admin dashboard
- Payment integration
```

---

## Support & Community

### Contributing Guidelines
Create CONTRIBUTING.md:
```markdown
# Contributing

1. Fork the repository
2. Create feature branch
3. Make changes
4. Test thoroughly
5. Submit pull request
```

### Code of Conduct
Create CODE_OF_CONDUCT.md using GitHub's template.

---

## Quick Commands Reference

```bash
# Initialize
git init
git add .
git commit -m "Initial commit"

# Remote
git remote add origin https://github.com/user/repo.git
git push -u origin main

# Daily work
git pull origin main
git checkout -b feature/new-feature
# ... make changes
git add .
git commit -m "Add new feature"
git push origin feature/new-feature

# Tags
git tag -a v1.0.0 -m "Release 1.0.0"
git push origin --tags

# Check status
git status
git log --oneline
git branch -a
```

---

## Next Steps

1. ✅ Create GitHub account (if you don't have one)
2. ✅ Create new repository on GitHub
3. ✅ Push code using commands above
4. ✅ Enable branch protection
5. ✅ Set up GitHub Issues templates
6. ✅ Configure GitHub Actions for CI/CD
7. ✅ Add repository topics
8. ✅ Create first release (v1.0.0)

---

*GitHub Setup Guide v1.0 - March 2026*
