<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?php echo $__env->yieldContent('title', 'Wycliffe Oganga — Senior Full-Stack Developer'); ?></title>
<meta name="description" content="<?php echo $__env->yieldContent('description', 'Senior Full-Stack Developer with 8+ years of experience in Laravel, Vue.js, React, and payment gateway integration. Available for hire.'); ?>" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    /* Project Cards with Image Preview */
.project-image {
  width: 100%;
  height: 200px;
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg, var(--navy-blue-light), var(--golden-bronze-dark));
}

.project-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top;
  transition: transform 0.3s ease;
}

.ow-project:hover .project-image img {
  transform: scale(1.05);
}

.project-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(8, 27, 49, 0.9);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
  backdrop-filter: blur(5px);
}

.project-overlay a {
  color: var(--golden-bronze);
  text-decoration: none;
  font-size: 1rem;
  font-weight: 600;
  padding: 0.75rem 1.5rem;
  border: 2px solid var(--golden-bronze);
  border-radius: 2rem;
  transition: all 0.3s ease;
  background: rgba(8, 27, 49, 0.8);
}

.project-overlay a:hover {
  background: var(--golden-bronze);
  color: var(--navy-blue);
  transform: scale(1.05);
}

.ow-project:hover .project-overlay {
  opacity: 1;
}

/* Alternative placeholder styles */
.project-image .fa,
.project-image i {
  font-size: 4rem;
  color: var(--golden-bronze);
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}
    /* Project Cards - Enhanced for live links */
.ow-project {
  background: rgba(255, 255, 255, 0.05);
  border-radius: var(--radius);
  overflow: hidden;
  transition: all 0.4s ease;
  border: 1px solid var(--border-light);
  cursor: pointer;
  display: flex;
  flex-direction: column;
}

.ow-project:hover {
  transform: translateY(-10px);
  background: rgba(255, 255, 255, 0.08);
  border-color: var(--golden-bronze);
  box-shadow: var(--shadow-glow);
}

.project-image {
  width: 100%;
  height: 180px;
  background: linear-gradient(135deg, var(--navy-blue-light), var(--golden-bronze-dark));
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
  position: relative;
}

.project-image i {
  font-size: 4rem;
  color: var(--golden-bronze);
  transition: all 0.3s ease;
}

.ow-project:hover .project-image i {
  transform: scale(1.1);
  color: white;
}

.project-content {
  padding: 1.5rem;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.project-content p {
  color: var(--text-secondary);
  font-size: 0.9rem;
  margin-bottom: 1rem;
  line-height: 1.5;
  flex: 1;
}

.project-tech {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin: 1rem 0;
}

.project-tech span {
  background: rgba(170, 131, 56, 0.2);
  padding: 0.25rem 0.75rem;
  border-radius: 2rem;
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--golden-bronze);
}

.project-links {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid var(--border-light);
}

.project-links a {
  color: var(--golden-bronze);
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.3s;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.project-links a:hover {
  color: var(--golden-bronze-light);
  gap: 0.8rem;
}
/* Brand Colors - Navy Blue Primary Background, Golden Bronze Accent */
:root {
  /* Brand Colors */
  --golden-bronze: #AA8338;
  --golden-bronze-light: #d4a84b;
  --golden-bronze-dark: #8a6a2d;
  --navy-blue: #081B31;
  --navy-blue-light: #0f2a4a;
  --navy-blue-dark: #041220;
  --light-gray: #E9E9E2;
  --charcoal: #231F20;
  
  /* Background & Surfaces */
  --bg-primary: var(--navy-blue);
  --bg-secondary: var(--navy-blue-light);
  --surface: rgba(255, 255, 255, 0.05);
  --surface-hover: rgba(255, 255, 255, 0.1);
  --surface-card: rgba(8, 27, 49, 0.8);
  
  /* Text Colors */
  --text-primary: #ffffff;
  --text-secondary: rgba(255, 255, 255, 0.7);
  --text-muted: rgba(255, 255, 255, 0.5);
  
  /* Borders */
  --border: rgba(170, 131, 56, 0.2);
  --border-light: rgba(255, 255, 255, 0.1);
  
  /* Accent */
  --accent: var(--golden-bronze);
  --accent-hover: var(--golden-bronze-dark);
  --accent-light: rgba(170, 131, 56, 0.1);
  
  /* Shadows */
  --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
  --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
  --shadow-lg: 0 10px 25px rgba(0,0,0,0.2);
  --shadow-glow: 0 0 20px rgba(170, 131, 56, 0.1);
  
  --radius: 1rem;
  --radius-sm: 0.5rem;
  --header-height: 80px;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Space Grotesk', system-ui, -apple-system, sans-serif;
  background: var(--bg-primary);
  color: var(--text-primary);
  line-height: 1.5;
  -webkit-font-smoothing: antialiased;
  padding-top: var(--header-height);
  overflow-x: hidden;
}

/* Animated background pattern */
body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-image: 
    radial-gradient(circle at 20% 80%, rgba(170, 131, 56, 0.08) 0%, transparent 50%),
    repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.02) 0px, rgba(255, 255, 255, 0.02) 2px, transparent 2px, transparent 8px);
  pointer-events: none;
  z-index: 0;
}

/* Main container - controls width */
.ow {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 2rem 4rem;
  width: 100%;
  position: relative;
  z-index: 1;
}

/* Ensure main content respects container width */
main {
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
}

main > * {
  width: 100%;
  max-width: 1280px;
}

/* Nav - Fixed/Sticky Header */
.ow-nav {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  background: rgba(8, 27, 49, 0.95);
  backdrop-filter: blur(10px);
  border-bottom: 2px solid var(--golden-bronze);
  box-shadow: var(--shadow-md);
  transition: all 0.3s ease;
}

.nav-container {
  max-width: 1280px;
  width: 100%;
  margin: 0 auto;
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.ow-nav.scrolled {
  background: rgba(8, 27, 49, 0.98);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.ow-mark {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  text-decoration: none;
  transition: transform 0.3s ease;
}

.ow-mark:hover {
  transform: scale(1.05);
}

.ow-badge {
  width: 2.5rem;
  height: 2.5rem;
  background: linear-gradient(135deg, var(--golden-bronze), var(--golden-bronze-dark));
  color: var(--navy-blue);
  border-radius: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.1rem;
  transition: all 0.3s ease;
}

.ow-mark-text strong {
  display: block;
  font-weight: 700;
  font-size: 1rem;
  color: var(--text-primary);
}

.ow-mark-text em {
  font-size: 0.75rem;
  color: var(--golden-bronze);
  font-style: normal;
  font-weight: 600;
}

.ow-nav nav {
  display: flex;
  gap: 2rem;
}

.ow-nav nav a {
  text-decoration: none;
  color: var(--text-secondary);
  font-weight: 500;
  transition: all 0.3s ease;
  position: relative;
}

.ow-nav nav a::before {
  content: '';
  position: absolute;
  bottom: -5px;
  left: 0;
  width: 0;
  height: 2px;
  background: var(--golden-bronze);
  transition: width 0.3s ease;
}

.ow-nav nav a:hover::before {
  width: 100%;
}

.ow-nav nav a:hover {
  color: var(--golden-bronze);
}

.ow-nav nav a.active {
  color: var(--golden-bronze);
}

/* Cards with glass morphism effect */
.ow-card {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
  border-radius: var(--radius);
  padding: 2rem;
  margin-bottom: 1.5rem;
  border: 1px solid var(--border);
  transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
  position: relative;
  overflow: hidden;
}

.ow-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--golden-bronze), transparent);
  transform: scaleX(0);
  transition: transform 0.4s ease;
}

.ow-card:hover::before {
  transform: scaleX(1);
}

.ow-card:hover {
  transform: translateY(-5px);
  background: rgba(255, 255, 255, 0.08);
  border-color: var(--golden-bronze);
  box-shadow: var(--shadow-glow);
}

.ow-card-glow {
  background: linear-gradient(135deg, rgba(8, 27, 49, 0.9), rgba(170, 131, 56, 0.1));
}

.ow-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
  margin-bottom: 1.5rem;
}

.ow-tag {
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  color: var(--golden-bronze);
  font-weight: 700;
  margin-bottom: 1rem;
  display: inline-block;
}

.ow-card h2 {
  font-size: 1.75rem;
  font-weight: 700;
  margin-bottom: 1rem;
  line-height: 1.2;
  color: var(--text-primary);
}

.ow-card p {
  color: var(--text-secondary);
  line-height: 1.6;
}

/* Hero Section */
.ow-hero {
  scroll-margin-top: 100px;
  position: relative;
}

.ow-hero-grid {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  gap: 2rem;
  align-items: start;
}

.ow-eyebrow {
  font-size: 0.7rem;
  letter-spacing: 0.1em;
  color: var(--golden-bronze);
  font-weight: 700;
  display: inline-block;
  margin-bottom: 1rem;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.7; }
}

.ow-hero-left h1 {
  font-size: 2.8rem;
  font-weight: 700;
  line-height: 1.2;
  margin-bottom: 1rem;
  color: var(--text-primary);
  animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.ow-hero-left h1 em {
  color: var(--golden-bronze);
  font-style: italic;
  position: relative;
  display: inline-block;
}

.ow-hero-left h1 em::after {
  content: '';
  position: absolute;
  bottom: 5px;
  left: 0;
  right: 0;
  height: 8px;
  background: rgba(170, 131, 56, 0.3);
  z-index: -1;
}

.ow-portrait-frame {
  width: 200px;
  height: 200px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--golden-bronze-light), var(--golden-bronze));
  display: flex;
  align-items: center;
  justify-content: center;
  border: 3px solid var(--golden-bronze);
  transition: all 0.3s ease;
  animation: float 3s ease-in-out infinite;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

.ow-portrait-frame:hover {
  transform: scale(1.05);
  box-shadow: var(--shadow-lg);
}

.ow-portrait-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.ow-hero-cta {
  display: flex;
  gap: 1rem;
  margin: 1.5rem 0;
  flex-wrap: wrap;
}

.ow-btn {
  padding: 0.75rem 1.5rem;
  border-radius: 2rem;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
  display: inline-block;
  position: relative;
  overflow: hidden;
  z-index: 1;
}

.ow-btn::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  transform: translate(-50%, -50%);
  transition: width 0.6s, height 0.6s;
  z-index: -1;
}

.ow-btn:hover::before {
  width: 300px;
  height: 300px;
}

.ow-btn.primary {
  background: var(--golden-bronze);
  color: var(--navy-blue);
}

.ow-btn.primary:hover {
  background: var(--golden-bronze-dark);
  transform: translateY(-2px);
  color: white;
  box-shadow: 0 5px 15px rgba(170, 131, 56, 0.4);
}

.ow-btn.ghost {
  border: 2px solid var(--golden-bronze);
  color: var(--text-primary);
  background: transparent;
}

.ow-btn.ghost:hover {
  background: var(--golden-bronze);
  border-color: var(--golden-bronze);
  color: var(--navy-blue);
  transform: translateY(-2px);
}

.ow-stats {
  display: flex;
  gap: 2rem;
  margin-top: 2rem;
  padding-top: 1.5rem;
  border-top: 2px solid var(--golden-bronze);
}

.ow-stats div {
  transition: transform 0.3s ease;
}

.ow-stats div:hover {
  transform: translateY(-5px);
}

.ow-stats div strong {
  display: block;
  font-size: 1.5rem;
  color: var(--golden-bronze);
}

.ow-stats div span {
  font-size: 0.75rem;
  color: var(--text-secondary);
  font-weight: 500;
}

/* Services */
.ow-services {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rem;
  margin-top: 1.5rem;
}

.ow-service {
  padding: 1rem;
  transition: all 0.3s ease;
  border-radius: var(--radius-sm);
}

.ow-service:hover {
  background: rgba(170, 131, 56, 0.1);
  transform: translateX(10px);
}

.ow-service-n {
  font-size: 2rem;
  font-weight: 700;
  color: var(--golden-bronze);
  opacity: 0.5;
  display: inline-block;
  margin-bottom: 1rem;
  transition: opacity 0.3s ease;
}

.ow-service:hover .ow-service-n {
  opacity: 1;
}

.ow-service h3 {
  margin-bottom: 0.5rem;
  font-size: 1.25rem;
  color: var(--text-primary);
}

.ow-service p {
  color: var(--text-secondary);
}

/* Experience */
.ow-exp {
  list-style: none;
  margin-top: 1.5rem;
}

.ow-exp li {
  margin-bottom: 1.5rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid var(--border-light);
  transition: all 0.3s ease;
  cursor: pointer;
}

.ow-exp li:hover {
  padding-left: 1rem;
  border-left: 3px solid var(--golden-bronze);
}

.ow-exp li:last-child {
  border-bottom: none;
}

.ow-exp-head {
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.5rem;
  font-weight: 700;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.ow-exp-head strong {
  color: var(--text-primary);
}

.ow-exp-head span {
  color: var(--golden-bronze);
  font-weight: 600;
  font-size: 0.85rem;
}

.ow-exp p {
  color: var(--text-secondary);
}

/* Project Gallery */
.ow-projects {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.ow-project {
  background: rgba(255, 255, 255, 0.05);
  border-radius: var(--radius);
  overflow: hidden;
  transition: all 0.4s ease;
  border: 1px solid var(--border-light);
  cursor: pointer;
}

.ow-project:hover {
  transform: translateY(-10px);
  background: rgba(255, 255, 255, 0.08);
  border-color: var(--golden-bronze);
  box-shadow: var(--shadow-glow);
}

.project-image {
  width: 100%;
  height: 200px;
  background: linear-gradient(135deg, var(--navy-blue-light), var(--golden-bronze-dark));
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.ow-project:hover .project-image {
  transform: scale(1.05);
}

.project-image i {
  font-size: 4rem;
  color: var(--golden-bronze);
}

.project-content {
  padding: 1.5rem;
}

.project-content p {
  color: var(--text-secondary);
}

.project-tech {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin: 1rem 0;
}

.project-tech span {
  background: rgba(170, 131, 56, 0.2);
  padding: 0.25rem 0.75rem;
  border-radius: 2rem;
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--golden-bronze);
}

.project-links {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.project-links a {
  color: var(--golden-bronze);
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 600;
  transition: color 0.3s;
}

.project-links a:hover {
  color: var(--golden-bronze-light);
}

/* Chips & Tools */
.ow-chips, .ow-tools {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
  margin-top: 1.5rem;
}

.ow-chip, .ow-tool {
  background: rgba(255, 255, 255, 0.05);
  padding: 0.5rem 1rem;
  border-radius: 2rem;
  font-size: 0.85rem;
  font-weight: 500;
  border: 1px solid var(--border-light);
  color: var(--text-secondary);
  transition: all 0.3s ease;
  cursor: pointer;
}

.ow-chip:hover, .ow-tool:hover {
  background: var(--golden-bronze);
  color: var(--navy-blue);
  border-color: var(--golden-bronze);
  transform: translateY(-2px);
}

/* Contact Section */
.ow-contact {
  text-align: center;
  background: linear-gradient(135deg, rgba(8, 27, 49, 0.9), rgba(170, 131, 56, 0.15));
  position: relative;
  overflow: hidden;
}

.ow-contact::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(170, 131, 56, 0.08) 0%, transparent 70%);
  animation: rotate 20s linear infinite;
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.ow-contact h2 {
  color: var(--text-primary);
  position: relative;
  z-index: 1;
}

.ow-contact p {
  position: relative;
  z-index: 1;
  color: var(--text-secondary);
}

.ow-contact-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-top: 2rem;
  flex-wrap: wrap;
  position: relative;
  z-index: 1;
}

/* Social Icons */
.social-links {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-top: 1.5rem;
}

.social-icon {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.05);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--golden-bronze);
  text-decoration: none;
  transition: all 0.3s ease;
  border: 1px solid var(--border-light);
}

.social-icon:hover {
  background: var(--golden-bronze);
  color: var(--navy-blue);
  transform: translateY(-5px);
  border-color: var(--golden-bronze);
}

/* Footer */
.ow-footer {
  text-align: center;
  padding: 2rem;
  color: var(--text-secondary);
  font-size: 0.85rem;
  border-top: 1px solid var(--border-light);
  margin-top: 2rem;
  background: rgba(8, 27, 49, 0.8);
  width: 100%;
}

/* Reveal animations */
.reveal {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1), transform 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1);
}

.reveal.is-visible {
  opacity: 1;
  transform: translateY(0);
}

.word {
  display: inline-block;
  opacity: 0;
  transform: translateY(15px);
  transition: opacity 0.5s ease, transform 0.5s ease;
  transition-delay: 0s;
}

.word.in {
  opacity: 1;
  transform: translateY(0);
}

.word-space {
  display: inline-block;
}

.word.accent {
  color: var(--golden-bronze);
}

.text-revealed {
  display: inline;
}

/* Scroll margin for anchor links */
section {
  scroll-margin-top: 100px;
}

/* Responsive */
@media (max-width: 1024px) {
  :root {
    --header-height: 120px;
  }
  
  .ow-hero-grid {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  
  .ow-portrait-frame {
    margin: 0 auto;
  }
  
  .ow-row {
    grid-template-columns: 1fr;
  }
  
  .ow-services {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .nav-container {
    flex-direction: column;
    gap: 1rem;
    padding: 1rem;
  }
  
  .ow-nav nav {
    gap: 1rem;
    flex-wrap: wrap;
    justify-content: center;
  }
  
  .ow {
    padding: 0 1rem 2rem;
  }
  
  .ow-stats {
    flex-direction: column;
    gap: 1rem;
  }
  
  body {
    padding-top: 120px;
  }
  
  .ow-hero-left h1 {
    font-size: 2rem;
  }
  
  .ow-projects {
    grid-template-columns: 1fr;
  }
}
</style>
</head>
<body>
  <!-- Fixed Header Section -->
  <header class="ow-nav" id="mainHeader">
    <div class="nav-container">
      <a href="#top" class="ow-mark">
        <span class="ow-badge">WO</span>
        <span class="ow-mark-text">
          <strong>Wycliffe Oganga</strong>
          <em>Senior Full-Stack Developer</em>
        </span>
      </a>
      <nav>
        <a href="#about" class="nav-link">About</a>
        <a href="#services" class="nav-link">Expertise</a>
        <a href="#experience" class="nav-link">Experience</a>
        <a href="#projects" class="nav-link">Projects</a>
        <a href="#contact" class="nav-link">Contact</a>
         <a href="<?php echo e(route('download.cv')); ?>" class="nav-link" style="color: var(--golden-bronze); border: 1px solid var(--golden-bronze); padding: 0.5rem 1rem; border-radius: 2rem;">
        <i class="fas fa-download"></i> Download CV
    </a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <!-- Footer Section -->
  <footer class="ow-footer">
    <span>© <span id="year"></span> Wycliffe Oganga</span>
    <span>Nairobi, Kenya · Available for freelance & full-time opportunities</span>
  </footer>
<script>
    // Set current year
    document.getElementById('year').textContent = new Date().getFullYear();
    
    // Add shadow on scroll
    window.addEventListener('scroll', function() {
        const header = document.getElementById('mainHeader');
        if (window.scrollY > 10) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Active link highlighting
    const sections = document.querySelectorAll('section');
    const navLinks = document.querySelectorAll('.nav-link');
    
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (scrollY >= (sectionTop - 150)) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });
    });
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Word split animations - FIXED: spaces preserved
    function splitTextToWords(selector) {
        document.querySelectorAll(selector).forEach(el => {
            const text = el.textContent.trim();
            if (!text) return;
            const words = text.split(/\s+/);
            // Use regular space instead of span for spacing
            el.innerHTML = words.map((w, i) => `<span class="word">${w}</span>${i < words.length - 1 ? ' ' : ''}`).join('');
            const accentWords = ['secure', 'scalable', 'performance', 'innovative', 'excellence', 'great', 'alive', 'sharp', 'easy'];
            Array.from(el.querySelectorAll('.word')).forEach(wsp => {
                const raw = wsp.textContent.replace(/[\W_]+/g, '').toLowerCase();
                if (accentWords.includes(raw)) {
                    wsp.classList.add('accent');
                }
            });
            el.classList.add('text-revealed');
        });
    }

    // Apply to these selectors only (removed paragraph selector to keep normal text)
    const selectors = [
        '.ow-hero h1',
        '.ow-service h3',
        '.ow-project-meta strong',
        '.ow-exp-head strong',
        '.ow-card h2'
    ];
    selectors.forEach(s => splitTextToWords(s));

    const reveals = Array.from(document.querySelectorAll('.reveal'));
    reveals.forEach((el, i) => el.dataset.revealIndex = i);
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                const idx = Number(e.target.dataset.revealIndex) || 0;
                const baseDelay = (idx % 6) * 80;
                e.target.style.transitionDelay = baseDelay + 'ms';
                e.target.classList.add('is-visible');

                const words = Array.from(e.target.querySelectorAll('.word'));
                words.forEach((w, wi) => {
                    const wordDelay = baseDelay + wi * 30;
                    w.style.transitionDelay = wordDelay + 'ms';
                    requestAnimationFrame(() => w.classList.add('in'));
                });

                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });
    reveals.forEach(el => io.observe(el));
</script>
</body>
</html><?php /**PATH C:\Users\WycliffeOgangaNyabug\Desktop\Portfolios\My_Portifolio\Wycliffe_portfolio\resources\views/layouts/app.blade.php ENDPATH**/ ?>