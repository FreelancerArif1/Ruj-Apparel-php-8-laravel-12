  <!-- ========== FOOTER ========== -->
    @php
    use App\Models\Service;
    $services = Service::where('status', 1)->select('title', 'slug')->orderBy('serial', 'asc')->limit(5)->get();
  @endphp
  <footer class="text-white-50 pb-2  pt-2 bg-welly">
    <div class="container pt-4 footer_wrapper">
      <div class="row g-4">
        <div class="col-lg-3">
            <a class="navbar-brand d-flex align-items-center nav_logo" href="/">
                <img src="/white-logo.png"
                    alt="logo-image">
            </a>
            <p class="mt-2 footer_about_us">
                <small  class="poland_office">Ruja Apparels company established by some energetic, enthusiasm group of </small>
                <!-- {{ Str::words(Helper::getSettings('application_toll_free'), 30, '...') }} -->
            </p>
                      
          <div class="mt-2 social_bar social_bar_footer">

          
            <a href="{{ Helper::getSettings('facebook_link') ?: '#' }}">
                <div class="single_media">
                    <i class="fa fa-facebook" aria-hidden="true"></i>
                </div>
            </a>

            <a href="{{ Helper::getSettings('linkedin_link') ?: '#' }}">
                <div class="single_media">
                    <i class="fa fa-linkedin" aria-hidden="true"></i>
                </div>
            </a>

            <a href="{{ Helper::getSettings('twitter_link') ?: '#' }}">
                <div class="single_media">
                    <i class="fa fa-twitter" aria-hidden="true"></i>
                </div>
            </a>

            <a href="{{ Helper::getSettings('youtube_link') ?: '#' }}">
                <div class="single_media">
                    <i class="fa fa-youtube-play" aria-hidden="true"></i>
                </div>
            </a>


          </div>
        </div>
        <div class="col-6 col-lg-2 quicklink">
          <h6 class="office_headline mb-3">Quick Links</h6>
          <ul class="list-unstyled">
              <li class="mb2"><a href="#" class="text-white-50 text-decoration-none"> <small class="poland_office">Home</small> </a></li>
              <li class="mb2"><a href="#" class="text-white-50 text-decoration-none"><small class="poland_office">About Us</small></a></li>
              
              <li class="mb2"><a href="#" class="text-white-50 text-decoration-none"><small class="poland_office">News</small></a></li>
              <li class="mb2"><a href="#" class="text-white-50 text-decoration-none"><small class="poland_office">Contact Us</small></a></li>
            </ul>
        </div>
        
        <div class="col-6 col-lg-2">
          <h6 class="office_headline mb-3">Poland Office</h6>
          <p class="small mb-1 poland_office"><i class="bi bi-geo-alt me-2"></i>{{ Helper::getSettings('application_address') }}</p>
          <a href="mailto:{{ Helper::getSettings('application_email') }}" class="text-decoration-none">
              <p class="small mb-1 poland_office">
                  <i class="bi bi-envelope me-2"></i>
                  {{ Helper::getSettings('application_email') }}
              </p>
          </a>

          <a href="tel:{{ Helper::getSettings('application_phone') }}" class="text-decoration-none">
              <p class="small mb-1 poland_office">
                  <i class="bi bi-telephone me-2"></i>
                  {{ Helper::getSettings('application_phone') }}
              </p>
          </a>
        </div>
        <div class="col-6 col-lg-2">
          <h6 class="office_headline mb-3">Spain Office</h6>
          <p class="small mb-1 poland_office"><i class="bi bi-geo-alt me-2"></i>{{ Helper::getSettings('application_address') }}</p>
          <a href="mailto:{{ Helper::getSettings('application_email') }}" class="text-decoration-none">
              <p class="small mb-1 poland_office">
                  <i class="bi bi-envelope me-2"></i>
                  {{ Helper::getSettings('application_email') }}
              </p>
          </a>

          <a href="tel:{{ Helper::getSettings('application_phone') }}" class="text-decoration-none">
              <p class="small mb-1 poland_office">
                  <i class="bi bi-telephone me-2"></i>
                  {{ Helper::getSettings('application_phone') }}
              </p>
          </a>
        </div>
        <div class="col-lg-3">
          <h6 class="office_headline mb-3">Bangladesh Office</h6>
          <p class="small mb-1 poland_office"><i class="bi bi-geo-alt me-2"></i>{{ Helper::getSettings('application_address') }}</p>
          <a href="mailto:{{ Helper::getSettings('application_email') }}" class="text-decoration-none">
              <p class="small mb-1 poland_office">
                  <i class="bi bi-envelope me-2"></i>
                  {{ Helper::getSettings('application_email') }}
              </p>
          </a>

          <a href="tel:{{ Helper::getSettings('application_phone') }}" class="text-decoration-none">
              <p class="small mb-1 poland_office">
                  <i class="bi bi-telephone me-2"></i>
                  {{ Helper::getSettings('application_phone') }}
              </p>
          </a>
        </div>
      </div>

      <hr class="border-secondary my-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center developed_by">
        <p class="small mb-2 mb-md-0">&copy; 2026 Ruja Apparels. All rights reserved.</p>
        <p class="small mb-0">Developed by  <a target="__blank" href="https://rujaapparels.com/">Ruja Apparels</a></p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  
  <!-- Custom JS -->
<script src="/frontend/assets/js/theme.js" defer></script>





    <drawer-opener id="drawer-overlay"></drawer-opener>
    <scroll-top>
        <div class="scroll-to-top">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
            </svg>
        </div>
    </scroll-top>
