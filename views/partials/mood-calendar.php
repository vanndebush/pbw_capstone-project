<!-- ! S: mood -->
<section id="mood" class="mood p-4">
  <div class="container">
    <div class="row mb-3">
      <div class="col">
        <h2 class="text-center display-6 fw-bold">Mood Calendar</h2>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-12 col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <button type="button" id="mood-prev" class="btn btn-secondary" aria-label="Previous month"><i class="bi bi-chevron-left"></i></button>
          <h5 id="mood-month" class="mb-0" aria-live="polite"></h5>
          <button type="button" id="mood-next" class="btn btn-secondary" aria-label="Next month"><i class="bi bi-chevron-right"></i></button>
        </div>
        <div class="mood-grid text-center fw-bold mb-1">
          <div>Sun</div>
          <div>Mon</div>
          <div>Tue</div>
          <div>Wed</div>
          <div>Thu</div>
          <div>Fri</div>
          <div>Sat</div>
        </div>
        <div id="mood-days" class="mood-grid"></div>
        <div class="d-flex justify-content-center column-gap-3 mt-3 small">
          <span><span class="mood-dot mood-positif"></span> Positif</span>
          <span><span class="mood-dot mood-netral"></span> Netral</span>
          <span><span class="mood-dot mood-negatif"></span> Negatif</span>
        </div>
        <ul id="mood-detail" class="list-unstyled text-center mt-3 mb-0" aria-live="polite"></ul>
      </div>
    </div>
  </div>
</section>
<!-- ! E: mood -->