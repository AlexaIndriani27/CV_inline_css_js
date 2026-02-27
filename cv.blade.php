<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CV - Alexa Indriani</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap"
      rel="stylesheet"
    />
    <style>
  /* ====== RESET & BASE ====== */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    background: #e1e1ea;
    font-family: "Roboto", sans-serif;
    padding: 20px;
    opacity: 0;
}

/* ====== LAYOUT UTAMA ====== */
.container {
    display: flex;
    align-items: stretch;
    gap: 20px;
}

/* ====== SIDEBAR KIRI ====== */
.left-box {
    background-color: #b30000;
    color: white;
    width: 300px;
    min-height: 100vh;
    box-shadow: 10px 10px 5px grey;
}

/* ====== FOTO ====== */
.top-left {
    position: relative;
    border-bottom: 3px solid white;
    height: 250px;
}

.top-left img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ====== BIODATA ====== */
.biodata {
    border-bottom: 2px solid white;
    margin: 20px;
    padding-bottom: 15px;
}

.bio-title {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 15px;
}

.bio-row {
    display: grid;
    grid-template-columns: 110px 10px 1fr;
    margin-bottom: 8px;
    font-size: 12px;
    align-items: start;
}

.bio-colon {
    text-align: center;
}

/* ====== OBJECTIVE, PHONE, EMAIL ====== */
.objective,
.phone,
.email {
    border-bottom: 2px solid white;
    margin: 15px;
    padding: 10px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.objective-img {
    width: 30px;
    flex-shrink: 0;
    border: 3px solid white;
}

.objective-text,
.phone-text,
.email-text {
    font-size: 12px;
    line-height: 1.6;
}

/* ====== KONTEN KANAN ====== */
.right-side {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* ====== BOX PUTIH (shared) ====== */
.work-experience,
.education,
.skills {
    background: white;
    box-shadow: 10px 10px 5px grey;
    padding: 25px;
}

.work-experience h1,
.education h1,
.skills h1 {
    margin-bottom: 20px;
}

/* ====== WORK EXPERIENCE ====== */
.work-experience {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.work-experience .jobs-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.work-experience .job-box {
    flex: 1 1 calc(33.333% - 20px);
}

/* ====== JOB BOX ====== */
.job-box {
    border-bottom: 3px solid #b30000;
    padding: 15px;
    transition: background-color 0.3s ease;
}

.job-box:hover {
    background-color: #f2f2f2;
}

.job-title {
    font-weight: bold;
    line-height: 1.5;
}

.job-date {
    color: #b30000;
    line-height: 1.5;
}

.job-description {
    line-height: 1.5;
}

/* ====== EDUCATION ====== */
.edu-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.edu-row .job-box {
    flex: 1 1 calc(33.333% - 20px);
}

/* ====== SKILLS ====== */
ul {
    list-style: none;
    margin-left: 20px;
}

li {
    background-color: #b30000;
    color: white;
    margin: 8px 0;
    padding: 6px;
}

/* ====== SCROLL ANIMATION ====== */
.hidden {
    opacity: 0;
    transform: translateY(20px);
    transition:
        opacity 0.6s ease,
        transform 0.6s ease;
}

.show {
    opacity: 1;
    transform: translateY(0);
}

    </style>
  </head>
  <body>
    <div class="container">
      <!-- SIDEBAR KIRI -->
      <div class="left-box">
        <div class="top-left">
          <img src="https://i2.wp.com/images.genshin-builds.com/genshin/characters/wanderer/image.png?strip=all&quality=100" alt="Foto Alexa Indriani" />
        </div>

        <div class="biodata">
          <h3 class="bio-title">Biodata</h3>

          <div class="bio-row">
            <span>Nama</span>
            <span class="bio-colon">:</span>
            <span>Alexa Indriani</span>
          </div>

          <div class="bio-row">
            <span>Tanggal Lahir</span>
            <span class="bio-colon">:</span>
            <span>27 Januari 2006</span>
          </div>

          <div class="bio-row">
            <span>Jenis Kelamin</span>
            <span class="bio-colon">:</span>
            <span>Perempuan</span>
          </div>

          <div class="bio-row">
            <span>Alamat</span>
            <span class="bio-colon">:</span>
            <span>Subang, Jawa Barat</span>
          </div>

          <div class="bio-row">
            <span>Status</span>
            <span class="bio-colon">:</span>
            <span>Mahasiswa</span>
          </div>
        </div>

        <div class="objective">
          <img
            class="objective-img"
            src="https://cdn4.iconfinder.com/data/icons/eldorado-user/40/user-128.png"
            alt="Objective Icon"
          />
          <p class="objective-text">
            Saya adalah mahasiswa dari Politeknik Negeri Subang jurusan
            Teknologi Informasi dan Komputer prodi Sistem Informasi yang
            tertarik pada system analyst. Terbiasa bekerja secara sendiri.
          </p>
        </div>

        <div class="phone">
          <img
            class="objective-img"
            src="https://www.clipartmax.com/png/middle/49-499117_1-phone-flat-icon-png.png"
            alt="Phone Icon"
          />
          <div class="phone-text">0895401442541<br />mobile phone</div>
        </div>

        <div class="email">
          <img
            class="objective-img"
            src="http://static.wixstatic.com/media/d822a6_af29afe70e1a4e9891f94a627914b6ec.png"
            alt="Email Icon"
          />
          <div class="email-text">
            alexaandrni6@gmail.com<br />personal<br /><br />
            alexa.10111003@student.polsub.ac.id<br />work
          </div>
        </div>
      </div>
      <!-- END SIDEBAR KIRI -->

      <!-- KONTEN KANAN -->
      <div class="right-side">
        <!-- WORK EXPERIENCE -->
        <div class="work-experience">
          <h1>Work Experience</h1>
          <div class="jobs-grid">
            <div class="job-box">
              <div class="job-title">Projek 1</div>
              <div class="job-date">2024</div>
              <div class="job-description">
                Sistem Pencatatan Stok Bahan Baku Keysha Kitchen
              </div>
            </div>

            <div class="job-box">
              <div class="job-title">Projek 2</div>
              <div class="job-date">2025</div>
              <div class="job-description">
                Sistem Pemesanan Online Berbasis PO Ataya's Bakery
              </div>
            </div>

            <div class="job-box">
              <div class="job-title">Projek 3</div>
              <div class="job-date">2026</div>
              <div class="job-description">
                Sistem Pendaftaran Online Pasien pada Klinik Hewan
              </div>
            </div>
          </div>
        </div>
        <!-- END WORK EXPERIENCE -->

        <!-- EDUCATION -->
        <div class="education">
          <h1>Education</h1>

          <div class="edu-row">
            <div class="job-box">
              <div class="job-title">Politeknik Negeri Subang</div>
              <div class="job-date">2024 - Sekarang</div>
              <div class="job-description">
                Informasi Teknologi dan Komputer
              </div>
            </div>

            <div class="job-box">
              <div class="job-title">SMAN 1 Subang</div>
              <div class="job-date">2020 - 2023</div>
              <div class="job-description">IPA</div>
            </div>

            <div class="job-box">
              <div class="job-title">SMPN 2 Subang</div>
              <div class="job-date">2017 - 2022</div>
              <div class="job-description">IPA</div>
            </div>
          </div>
        </div>
        <!-- END EDUCATION -->

        <!-- SKILLS -->
        <div class="skills">
          <h1>Skills</h1>
          <ul>
            <li>Management Resource</li>
            <li>Teliti dan Detail</li>
          </ul>
        </div>
        <!-- END SKILLS -->
      </div>
      <!-- END KONTEN KANAN -->
    </div>
    <!-- END CONTAINER -->

    <script>
      // Fade in saat halaman load
document.addEventListener("DOMContentLoaded", function () {
    document.body.style.transition = "opacity 0.8s ease";
    document.body.style.opacity = "1";
});

// Scroll reveal
const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("show");
            }
        });
    },
    { threshold: 0.2 },
);

document.querySelectorAll(".job-box, .skills, .education").forEach((el) => {
    el.classList.add("hidden");
    observer.observe(el);
});

    </script>
  </body>
</html>
