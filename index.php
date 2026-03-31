<?php
// index.php - CV Builder Form
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CV Builder</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="form-page">

  <!-- Background texture -->
  <div class="bg-texture"></div>

  <div class="form-wrapper">

    <!-- Header -->
    <header class="form-header">
      <div class="header-ornament">✦</div>
      <h1 class="form-title">CV Builder</h1>
      <p class="form-subtitle">.</p>
      <div class="header-line"></div>
    </header>

    <!-- Main Form -->
    <form action="cv.php" method="POST" enctype="multipart/form-data" class="cv-form" id="cvForm">

      <!-- ── SECTION 1: Personal Info ── -->
      <section class="form-section" data-section="01">
        <div class="section-label">
          <span class="section-num"></span>
          <h2 class="section-title">Personal Information</h2>
        </div>

        <div class="field-grid">

          <div class="field-group photo-group">
            <label class="field-label" for="photo">Profile Photo</label>
            <div class="photo-upload-area" id="photoArea">
              <div class="photo-placeholder" id="photoPlaceholder">
                <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                  <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
                <span>Upload Photo</span>
                <small>JPG, PNG · Max 5MB</small>
              </div>
              <img id="photoPreview" src="" alt="Preview" class="photo-preview hidden" />
            </div>
            <input type="file" id="photo" name="photo" accept="image/*" class="file-input" />
          </div>

          <div class="fields-right">
            <div class="field-group">
              <label class="field-label" for="full_name">Full Name <span class="req">*</span></label>
              <input type="text" id="full_name" name="full_name" class="field-input" placeholder="" required />
            </div>

            <div class="field-row">
              <div class="field-group">
                <label class="field-label" for="job_title">Professional Title <span class="req">*</span></label>
                <input type="text" id="job_title" name="job_title" class="field-input" placeholder="" required />
              </div>
              <div class="field-group">
                <label class="field-label" for="email">Email Address <span class="req">*</span></label>
                <input type="email" id="email" name="email" class="field-input" placeholder="" required />
              </div>
            </div>

            <div class="field-row">
              <div class="field-group">
                <label class="field-label" for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label" for="location">Location</label>
                <input type="text" id="location" name="location" class="field-input" placeholder="" />
              </div>
            </div>

            <div class="field-row">
              <div class="field-group">
                <label class="field-label" for="linkedin">LinkedIn</label>
                <input type="url" id="linkedin" name="linkedin" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label" for="website">Portfolio / Website</label>
                <input type="url" id="website" name="website" class="field-input" placeholder="" />
              </div>
            </div>
          </div>

        </div>
      </section>

      <!-- ── SECTION 2: About ── -->
      <section class="form-section" data-section="02">
        <div class="section-label">
          <span class="section-num"></span>
          <h2 class="section-title">Professional Summary</h2>
        </div>
        <div class="field-group">
          <label class="field-label" for="summary">About You <span class="req">*</span></label>
          <textarea id="summary" name="summary" class="field-textarea" rows="5"
            placeholder="" required></textarea>
          <span class="char-count"><span id="summaryCount">0</span> / 600</span>
        </div>
      </section>

      <!-- ── SECTION 3: Experience ── -->
      <section class="form-section" data-section="03">
        <div class="section-label">
          <span class="section-num"></span>
          <h2 class="section-title">Work Experience</h2>
        </div>

        <div id="experienceContainer">
          <div class="repeatable-item" data-item="1">
            <div class="item-header">
              <span class="item-badge">Position 1</span>
              <button type="button" class="btn-remove" onclick="removeItem(this)" style="display:none;">✕ Remove</button>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Job Title</label>
                <input type="text" name="exp_title[]" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label">Company</label>
                <input type="text" name="exp_company[]" class="field-input" placeholder="" />
              </div>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Start Date</label>
                <input type="month" name="exp_start[]" class="field-input" />
              </div>
              <div class="field-group">
                <label class="field-label">End Date</label>
                <input type="month" name="exp_end[]" class="field-input" placeholder="" />
              </div>
            </div>
            <div class="field-group">
              <label class="field-label">Key Responsibilities & Achievements</label>
              <textarea name="exp_desc[]" class="field-textarea" rows="3"
                placeholder=""></textarea>
            </div>
          </div>
        </div>

        <button type="button" class="btn-add" onclick="addExperience()">
          <span>+</span> Add Another Position
        </button>
      </section>

      <!-- ── SECTION 4: Education ── -->
      <section class="form-section" data-section="04">
        <div class="section-label">
          <span class="section-num"></span>
          <h2 class="section-title">Education</h2>
        </div>

        <div id="educationContainer">
          <div class="repeatable-item" data-item="1">
            <div class="item-header">
              <span class="item-badge">Degree 1</span>
              <button type="button" class="btn-remove" onclick="removeItem(this)" style="display:none;">✕ Remove</button>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Degree / Qualification</label>
                <input type="text" name="edu_degree[]" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label">School / University</label>
                <input type="text" name="edu_school[]" class="field-input" placeholder="" />
              </div>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Year Graduated / Expected</label>
                <input type="text" name="edu_year[]" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label">GWA / Honors (optional)</label>
                <input type="text" name="edu_gwa[]" class="field-input" placeholder="" />
              </div>
            </div>
          </div>
        </div>

        <button type="button" class="btn-add" onclick="addEducation()">
          <span>+</span> Add Another Degree
        </button>
      </section>

      <!-- ── SECTION 5: Skills ── -->
      <section class="form-section" data-section="05">
        <div class="section-label">
          <span class="section-num"></span>
          <h2 class="section-title">Skills & Expertise</h2>
        </div>
        <div class="field-row">
          <div class="field-group">
            <label class="field-label" for="skills_tech">Technical Skills</label>
            <textarea id="skills_tech" name="skills_tech" class="field-textarea" rows="3"
              placeholder=""></textarea>
          </div>
          <div class="field-group">
            <label class="field-label" for="skills_soft">Soft Skills</label>
            <textarea id="skills_soft" name="skills_soft" class="field-textarea" rows="3"
              placeholder=""></textarea>
          </div>
        </div>
        <div class="field-group">
          <label class="field-label" for="languages">Languages</label>
          <input type="text" id="languages" name="languages" class="field-input"
            placeholder="" />
        </div>
      </section>

      <!-- ── SECTION 6: Extras ── -->
      <section class="form-section" data-section="06">
        <div class="section-label">
          <span class="section-num"></span>
          <h2 class="section-title">Certifications & Awards</h2>
        </div>
        <div class="field-group">
          <label class="field-label" for="certifications">Certifications</label>
          <textarea id="certifications" name="certifications" class="field-textarea" rows="3"
            placeholder=""></textarea>
        </div>
        <div class="field-group">
          <label class="field-label" for="awards">Awards & Achievements</label>
          <textarea id="awards" name="awards" class="field-textarea" rows="3"
            placeholder=""></textarea>
        </div>
        <div class="field-group">
          <label class="field-label" for="interests">Interests & Hobbies</label>
          <input type="text" id="interests" name="interests" class="field-input"
            placeholder="" />
        </div>
      </section>

      <!-- CV Color Theme -->
      <section class="form-section theme-section" data-section="07">
        <div class="section-label">
          <span class="section-num"></span>
          <h2 class="section-title">Theme</h2>
        </div>
        <div class="theme-options">
          <label class="theme-swatch" style="--c:#1a1a2e">
            <input type="radio" name="accent_color" value="#509b0a" checked />
            <span class="swatch" title=""></span>
            <small>Midnight</small>
          </label>
          <label class="theme-swatch" style="--c:#7c3aed">
            <input type="radio" name="accent_color" value="#3b91d8" />
            <span class="swatch" title=""></span>
            <small>Violet</small>
          </label>
          <label class="theme-swatch" style="--c:#b45309">
            <input type="radio" name="accent_color" value="#d908ec" />
            <span class="swatch" title=""></span>
            <small>Amber</small>
          </label>
          <label class="theme-swatch" style="--c:#0f766e">
            <input type="radio" name="accent_color" value="#000000" />
            <span class="swatch" title=""></span>
            <small>Teal</small>
          </label>
          <label class="theme-swatch" style="--c:#be123c">
            <input type="radio" name="accent_color" value="#ffffff" />
            <span class="swatch" title=""></span>
            <small>Crimson</small>
          </label>
          <label class="theme-swatch" style="--c:#1d4ed8">
            <input type="radio" name="accent_color" value="#d884c3" />
            <span class="swatch" title=""></span>
            <small>Royal</small>
          </label>
        </div>
      </section>

      <!-- Submit -->
      <div class="form-footer">
        <p class="footer-note">Fields marked <span class="req">*</span> are required.</p>
        <button type="submit" class="btn-generate" id="submitBtn">
          <span class="btn-text">Generate CV</span>
          <span class="btn-arrow">→</span>
        </button>
      </div>

    </form>
  </div>

  <script src="form.js"></script>
</body>
</html>
