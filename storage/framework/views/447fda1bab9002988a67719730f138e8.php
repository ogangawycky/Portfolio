<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Wycliffe Oganga - CV</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            line-height: 1.6;
            color: #231F20;
            background: white;
            padding: 40px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Header */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #AA8338;
        }
        
        .name {
            font-size: 32px;
            font-weight: bold;
            color: #081B31;
            margin-bottom: 5px;
        }
        
        .title {
            font-size: 18px;
            color: #AA8338;
            margin-bottom: 15px;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #555;
            margin-top: 10px;
        }
        
        .contact-info span {
            margin: 0 10px;
        }
        
        /* Sections */
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #081B31;
            border-left: 4px solid #AA8338;
            padding-left: 12px;
            margin-bottom: 15px;
        }
        
        /* Summary */
        .summary {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.5;
        }
        
        /* Experience */
        .experience-item {
            margin-bottom: 20px;
        }
        
        .experience-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }
        
        .job-title {
            font-size: 16px;
            font-weight: bold;
            color: #081B31;
        }
        
        .company {
            font-size: 14px;
            color: #AA8338;
            font-weight: 500;
        }
        
        .period {
            font-size: 12px;
            color: #666;
        }
        
        .experience-description {
            font-size: 13px;
            margin-bottom: 8px;
            color: #333;
        }
        
        .achievements {
            margin-left: 20px;
            list-style: disc;
        }
        
        .achievements li {
            font-size: 12px;
            margin-bottom: 5px;
            color: #555;
        }
        
        /* Skills */
        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .skill-tag {
            background: #081B31;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }
        
        /* Projects */
        .project-item {
            margin-bottom: 12px;
        }
        
        .project-name {
            font-weight: bold;
            font-size: 14px;
            color: #081B31;
        }
        
        .project-desc {
            font-size: 12px;
            color: #555;
            margin-left: 15px;
        }
        
        /* Education */
        .education-item {
            margin-bottom: 12px;
        }
        
        .degree {
            font-weight: bold;
            font-size: 14px;
            color: #081B31;
        }
        
        .school {
            font-size: 13px;
            color: #AA8338;
        }
        
        .edu-year {
            font-size: 11px;
            color: #666;
        }
        
        /* Stats */
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 15px;
            background: linear-gradient(135deg, #081B31, #0a2540);
            border-radius: 8px;
            color: white;
            text-align: center;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #AA8338;
        }
        
        .stat-label {
            font-size: 10px;
            margin-top: 5px;
            color: #E9E9E2;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #999;
        }
        
        @media print {
            body {
                padding: 20px;
            }
            .section {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="name"><?php echo e($name); ?></div>
            <div class="title"><?php echo e($title); ?></div>
            <div class="contact-info">
                <span>📧 <?php echo e($email); ?></span>
                <span>📱 <?php echo e($phone); ?></span>
                <span>📍 <?php echo e($location); ?></span>
                <span>🔗 linkedin.com/in/oganga-wycliffe</span>
                <span>🐙 github.com/ogangawycky</span>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo e($years_experience); ?></div>
                <div class="stat-label">Years Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo e($projects_count); ?></div>
                <div class="stat-label">Projects Delivered</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo e($users_count); ?></div>
                <div class="stat-label">Users Served</div>
            </div>
        </div>
        
        <!-- Professional Summary -->
        <div class="section">
            <div class="section-title">Professional Summary</div>
            <div class="summary"><?php echo e($summary); ?></div>
        </div>
        
        <!-- Work Experience -->
        <div class="section">
            <div class="section-title">Work Experience</div>
            <?php $__currentLoopData = $experience; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="experience-item">
                <div class="experience-header">
                    <div>
                        <span class="job-title"><?php echo e($exp['title']); ?></span>
                        <span class="company"> at <?php echo e($exp['company']); ?></span>
                    </div>
                    <span class="period"><?php echo e($exp['period']); ?></span>
                </div>
                <div class="experience-description"><?php echo e($exp['description']); ?></div>
                <ul class="achievements">
                    <?php $__currentLoopData = $exp['achievements']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $achievement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($achievement); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Technical Skills -->
        <div class="section">
            <div class="section-title">Technical Skills</div>
            <div class="skills-grid">
                <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="skill-tag"><?php echo e($skill); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <!-- Key Projects -->
        <div class="section">
            <div class="section-title">Key Projects</div>
            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="project-item">
                <div class="project-name">• <?php echo e($project['name']); ?></div>
                <div class="project-desc"><?php echo e($project['description']); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Education -->
        <div class="section">
            <div class="section-title">Education</div>
            <?php $__currentLoopData = $education; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="education-item">
                <div class="degree"><?php echo e($edu['degree']); ?></div>
                <div class="school"><?php echo e($edu['school']); ?> | <?php echo e($edu['year']); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>References available upon request | Available for freelance & full-time opportunities</p>
            <p>Generated on <?php echo e(date('F j, Y')); ?></p>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\WycliffeOgangaNyabug\Desktop\Portfolios\My_Portifolio\Wycliffe_portfolio\resources\views/pdf/cv.blade.php ENDPATH**/ ?>