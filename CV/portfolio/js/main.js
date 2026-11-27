(function () {
  'use strict';
  const data = window.portfolioData;
  const defaultProjects = (data.projects || []).map((project) => ({ ...project }));
  const defaultCertificates = (data.certificates || []).map((certificate) => ({ ...certificate }));
  const $ = (id) => document.getElementById(id);
  const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
  const imageUrl = (value) => { const match = String(value || '').match(/drive\.google\.com\/file\/d\/([^/]+)/); return match ? `https://drive.google.com/uc?export=view&id=${match[1]}` : value; };
  const stored = localStorage.getItem('portfolioData');
  const sampleProjectTitles = new Set(['Nebula Dashboard', 'Kitsune Studio', 'Pulse Mobile']);
  const applyData = (source) => {
    Object.assign(data, source);
    const savedProjects = Array.isArray(source.projects) ? source.projects.filter((project) => !sampleProjectTitles.has(project.title)) : [];
    const projectMap = new Map(defaultProjects.map((project) => [project.title, { ...project }]));
    savedProjects.forEach((project) => {
      const original = projectMap.get(project.title) || {};
      projectMap.set(project.title, { ...original, ...project, image: project.image || original.image || '' });
    });
    data.projects = Array.from(projectMap.values());
    const savedCertificates = Array.isArray(source.certificates) ? source.certificates : [];
    const certificateMap = new Map(defaultCertificates.map((certificate) => [certificate.title, { ...certificate }]));
    savedCertificates.forEach((certificate) => {
      const original = certificateMap.get(certificate.title) || {};
      certificateMap.set(certificate.title, { ...original, ...certificate, image: certificate.image || original.image || '' });
    });
    data.certificates = Array.from(certificateMap.values());
  };
  if (stored) { try { applyData(JSON.parse(stored)); } catch (_) {} }
  fetch('api.php').then(response => response.ok ? response.json() : null).then(remote => { if (remote) { applyData(remote); render(); hydrateUploadedFiles().catch(() => {}); } }).catch(() => {});
  window.addEventListener('storage', (event) => {
    if (event.key !== 'portfolioData' || !event.newValue) return;
    try { applyData(JSON.parse(event.newValue)); render(); } catch (_) {}
  });
  async function hydrateUploadedFiles() {
    const items = [...(data.projects || []), ...(data.certificates || [])];
    await Promise.all(items.map(async (item) => {
      const id = item.imageFileId;
      if (id) item.image = await window.portfolioFileStorage.getUrl(id);
    }));
    render();
  }

  function render() {
    const p = data.profile;
    ['heroName', 'footerName', 'navLogo'].forEach((id) => { if ($(id)) $(id).textContent = id === 'navLogo' ? (p.name || 'PORTFOLIO').toUpperCase() : p.name; });
    if ($('heroDesc')) $('heroDesc').textContent = p.description;
    if ($('heroPhoto')) $('heroPhoto').src = p.photo || 'data:image/svg+xml,' + encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 640"><defs><linearGradient id="g" x1="0" x2="1"><stop stop-color="#8b5cf6"/><stop offset="1" stop-color="#22d3ee"/></linearGradient></defs><rect width="500" height="640" fill="#0b1028"/><circle cx="250" cy="190" r="104" fill="url(#g)"/><path fill="#121936" d="M90 620c12-176 74-260 160-260s148 84 160 260z"/><path fill="#e8e9ff" d="M151 184c0-111 199-145 211 10-31-47-65-61-99-52-38 10-67 42-112 42z"/><circle cx="211" cy="206" r="10" fill="#0b1028"/><circle cx="289" cy="206" r="10" fill="#0b1028"/><path d="M220 260q30 18 60 0" fill="none" stroke="#f7a8d4" stroke-width="7" stroke-linecap="round"/><path d="M140 360h220" stroke="#a855f7" stroke-width="3" opacity=".7"/></svg>`);
    if ($('typing')) typeText(p.role || 'Creative Developer');
if ($('personalInfo')) $('personalInfo').innerHTML = [['Domisili', p.address], ['Bahasa', p.languages], ['Email', p.email], ['Telepon', p.phone]].filter(([, value]) => value).map(([k,v]) => `<div class="info-row"><span>${esc(k)}</span><strong>${esc(v)}</strong></div>`).join('');
    ['personality','careerGoal','vision','mission'].forEach(id => { if ($(id)) $(id).textContent = p[id] || ''; });
    if ($('educationTimeline')) $('educationTimeline').innerHTML = data.education.map(item => timeline(item, 'EDU')).join('');
    if ($('experienceTimeline')) $('experienceTimeline').innerHTML = data.experience.map(item => timeline(item, 'EXP')).join('');
    if ($('skillsGrid')) $('skillsGrid').innerHTML = data.skills.map(s => `<article class="skill-card glass"><div class="skill-top"><span class="skill-icon" aria-hidden="true">${esc(s.icon)}</span><div><h3>${esc(s.name)}</h3></div></div></article>`).join('');
    if ($('softSkillsGrid')) $('softSkillsGrid').innerHTML = data.softSkills.map(s => `<article class="skill-card glass soft-skill-card"><div class="skill-top"><span class="skill-icon" aria-hidden="true">${esc(s.icon)}</span><div><h3>${esc(s.name)}</h3></div></div></article>`).join('');
    if ($('careerInterests')) $('careerInterests').innerHTML = data.careerInterests.map((interest, index) => `<article class="career-interest-card glass"><span class="career-interest-number">0${index + 1}</span><h3>${esc(interest)}</h3></article>`).join('');
    if ($('projectsGrid')) $('projectsGrid').innerHTML = data.projects.length ? data.projects.map((x, i) => `<article class="project-card glass"><div class="project-image ${x.image ? '' : 'project-placeholder'}">${x.image ? `<img loading="lazy" src="${esc(imageUrl(x.image))}" alt="${esc(x.title)}">` : `<span class="project-icon" aria-hidden="true">${esc(x.icon || '✦')}</span><span class="project-placeholder-label">Gambar proyek dapat ditambahkan</span>`}<span class="project-index">0${i+1}</span></div><div class="project-body"><div class="project-meta"><span>${esc(x.type)}</span></div><h3>${esc(x.title)}</h3><p>${esc(x.description)}</p><p class="project-category">${esc(x.category || '')}</p>${x.tech?.length ? `<div class="tech-list">${x.tech.map(t => `<span>${esc(t)}</span>`).join('')}</div>` : ''}${x.link ? `<div class="project-links"><a class="btn btn-outline" href="${esc(x.link)}" target="_blank" rel="noopener noreferrer">${esc(x.linkLabel || 'View Project')}</a></div>` : ''}</div></article>`).join('') : '<p class="empty-state glass">Belum ada proyek yang dicantumkan.</p>';
if ($('certsGrid')) $('certsGrid').innerHTML = data.certificates.map(x => `<article class="cert-card glass">${x.image ? `<img loading="lazy" src="${esc(imageUrl(x.image))}" alt="${esc(x.title)}">` : '<div class="certificate-placeholder" aria-hidden="true">\u2713</div>'}<div><span>${esc(x.year)}</span><h3>${esc(x.title)}</h3><p>${esc(x.issuer)}</p>${x.image ? `<button class="text-btn" data-image="${esc(imageUrl(x.image))}">Lihat sertifikat</button>` : ''}</div></article>`).join('');
if ($('contactList')) $('contactList').innerHTML = [['Email', p.email, `mailto:${p.email}`], ['WhatsApp', p.phone, `https://wa.me/${(p.phone || '').replace(/\D/g,'')}`], ['LinkedIn', 'Profil LinkedIn', p.socials.linkedin], ['GitHub', 'Profil GitHub', p.socials.github]].filter(([, value, href]) => value && href && href !== '#').map(([k,v,h]) => `<a class="contact-row" href="${esc(h)}" target="_blank"><span>${esc(k)}</span><strong>${esc(v)}</strong></a>`).join('');
    if ($('waButton')) $('waButton').href = `https://wa.me/${(p.phone || '').replace(/\D/g,'')}`;
    if ($('year')) $('year').textContent = new Date().getFullYear();
  }
  function timeline(x, label) { return `<article class="timeline-item"><div class="timeline-dot"></div><div class="timeline-content glass"><span class="timeline-label">${label} / ${esc(x.years)}</span><h3>${esc(x.title || x.school)}</h3><h4>${esc(x.company || x.major)}</h4><p>${esc(x.detail)}</p></div></article>`; }
  let typingTimer;
  function typeText(text) { clearInterval(typingTimer); let i=0; typingTimer = setInterval(() => { if ($('typing')) $('typing').textContent = text.slice(0, ++i); if (i >= text.length) clearInterval(typingTimer); }, 55); }
  function init() {
    render();
    hydrateUploadedFiles().catch(() => {});
    const loader = $('loader'); requestAnimationFrame(() => setTimeout(() => loader && loader.classList.add('hidden'), 260));
    $('themeToggle')?.addEventListener('click', () => { const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark'; document.documentElement.dataset.theme = next; localStorage.setItem('theme', next); });
    const savedTheme = localStorage.getItem('theme'); if (savedTheme) document.documentElement.dataset.theme = savedTheme;
    $('navToggle')?.addEventListener('click', () => $('navMenu').classList.toggle('open'));
    document.querySelectorAll('.nav-link').forEach(a => a.addEventListener('click', () => $('navMenu')?.classList.remove('open')));
    window.addEventListener('scroll', () => { $('navbar')?.classList.toggle('scrolled', scrollY > 40); $('backToTop')?.classList.toggle('show', scrollY > 500); });
    $('backToTop')?.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
    $('downloadCV')?.addEventListener('click', () => data.profile.cv ? location.href = data.profile.cv : toast('Tambahkan link CV PDF di data profile terlebih dahulu.'));
    $('contactForm')?.addEventListener('submit', (e) => { e.preventDefault(); toast('Pesan siap dikirim — hubungkan form ini ke backend/email service saat production.'); e.target.reset(); });
    initAnimeTilt();
    document.addEventListener('click', (e) => { const btn = e.target.closest('[data-image]'); if (btn) { $('modalBody').innerHTML = `<img src="${btn.dataset.image}" alt="Certificate preview">`; $('modal').classList.add('show'); } if (e.target.closest('#modalClose') || e.target.id === 'modal') $('modal').classList.remove('show'); });
    const canvas = $('particles'), ctx = canvas?.getContext('2d'); if (canvas && ctx) { const resize = () => { canvas.width = innerWidth; canvas.height = innerHeight; }; resize(); addEventListener('resize', resize); const stars = Array.from({length: 55}, () => ({x: Math.random(), y: Math.random(), r: Math.random()*1.5})); function draw(){ctx.clearRect(0,0,canvas.width,canvas.height); ctx.fillStyle='rgba(168,85,247,.65)'; stars.forEach(s=>{ctx.beginPath();ctx.arc(s.x*canvas.width,s.y*canvas.height,s.r,0,7);ctx.fill()}); requestAnimationFrame(draw)} draw(); }
  }
  function initAnimeTilt() {
    if (matchMedia('(pointer: coarse)').matches) return;
    document.querySelectorAll('[data-tilt-card]').forEach((poster) => {
      const card = poster.closest('.anime-card');
      if (!card) return;
      let frame;
      poster.addEventListener('pointermove', (event) => {
        const rect = poster.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - 0.5;
        const y = (event.clientY - rect.top) / rect.height - 0.5;
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(() => {
          card.style.setProperty('--tilt-x', `${(-y * 7).toFixed(2)}deg`);
          card.style.setProperty('--tilt-y', `${(x * 7).toFixed(2)}deg`);
          poster.style.setProperty('--image-x', `${(x * -16).toFixed(1)}px`);
          poster.style.setProperty('--image-y', `${(y * -12).toFixed(1)}px`);
        });
      });
      poster.addEventListener('pointerleave', () => {
        cancelAnimationFrame(frame);
        card.style.setProperty('--tilt-x', '0deg');
        card.style.setProperty('--tilt-y', '0deg');
        poster.style.setProperty('--image-x', '0px');
        poster.style.setProperty('--image-y', '0px');
      });
    });
  }
  function toast(message) { const t = $('toast'); if (!t) return; t.textContent = message; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 3200); }
  document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();
})();
