<?php include 'includes/header.php'; ?>


        <!-- Hero Section -->
        <section
          id="hero"
          class="relative pt-24 pb-10 md:py-0 min-h-[85dvh] md:min-h-[100dvh] w-full flex flex-col items-center justify-center overflow-hidden"
        >
          <div class="absolute inset-0">
            <img
              alt="OHANA Beach Restaurant"
              class="w-full h-full object-cover"
              src="https://readdy.ai/api/search-image?query=Beach%20restaurant%20terrace%20at%20golden%20hour%20sunset%20with%20mediterranean%20sea%20view%20warm%20amber%20light%20coral%20tones%20elegant%20outdoor%20dining%20wooden%20deck%20tropical%20palm%20trees%20editorial%20lifestyle%20photography&amp;width=1920&amp;height=1080&amp;seq=ohana-hero-bg&amp;orientation=landscape"
            />
            <div
              class="absolute inset-0 bg-gradient-to-b from-coral-950/50 via-coral-950/40 to-coral-950/60"
            ></div>
          </div>
          <div class="relative z-10 text-center px-4 w-full max-w-4xl mx-auto">
            <div
              class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-8 animate-fade-in"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-sand-300"></span>
              <span
                class="text-xs md:text-sm text-white/90 font-medium tracking-wide"
                data-i18n="hero_tag"
                >Oba, Alanya · Deniz Kenarında</span
              >
            </div>
            <div class="mb-6 animate-fade-in">
              <img
                alt="OHANA"
                class="w-20 h-20 md:w-24 md:h-24 rounded-full mx-auto object-cover border-2 border-white/30 shadow-2xl"
                src="https://static.readdy.ai/image/359dcf8f0c1a9000baa87c0d5ca1427c/b3550de0ddd277c1f28ec577f4f6f91b.jpeg"
              />
            </div>
            <h1
              class="font-display text-4xl sm:text-5xl md:text-6xl lg:text-7xl text-white leading-tight mb-4 animate-slide-up"
            >
              <span class="block" data-i18n="hero_t1">Akdeniz'in</span
              ><span class="block"
                ><em class="text-sand-300" data-i18n="hero_t2"
                  >Lezzeti & Ruhu</em
                ></span
              >
            </h1>
            <p
              class="text-sm md:text-base text-white/80 max-w-xl mx-auto mb-8 leading-relaxed animate-fade-in"
              style="animation-delay: 0.2s"
              data-i18n="hero_desc"
            >
              Oba sahilinin büyüleyici atmosferinde, taze malzemeler ve zengin
              menüyle unutulmaz anlar.
            </p>
            <div
              class="flex flex-col sm:flex-row items-center justify-center gap-3 mb-12 animate-fade-in"
              style="animation-delay: 0.3s"
            >
              <button
                class="btn-primary w-full sm:w-auto px-8 py-3.5 text-sm nav-link"
                data-target="#menu"
                data-i18n="btn_menu"
              >
                Menüyü İncele
              </button>
              <button
                class="btn-gold w-full sm:w-auto px-8 py-3.5 text-sm nav-link"
                data-target="#reservation"
                data-i18n="btn_res"
               data-i18n="nav_res">
                Rezervasyon Yap
              </button>
            </div>
            <div
              class="flex items-center justify-center gap-6 md:gap-10 animate-fade-in"
              style="animation-delay: 0.4s"
            >
              <div class="text-center">
                <div
                  class="font-display text-2xl md:text-3xl text-white font-semibold"
                >
                  4.7<span class="text-sand-300 text-lg">★</span>
                </div>
                <div
                  class="text-[10px] md:text-xs text-white/60 mt-1"
                  data-i18n="stat_rev"
                >
                  Google Yorumu
                </div>
              </div>
              <div class="w-px h-8 bg-white/20"></div>
              <div class="text-center">
                <div
                  class="font-display text-2xl md:text-3xl text-white font-semibold"
                >
                  10<span class="text-sand-300 text-lg">+</span>
                </div>
                <div
                  class="text-[10px] md:text-xs text-white/60 mt-1"
                  data-i18n="stat_exp"
                >
                  Yıllık Deneyim
                </div>
              </div>
              <div class="w-px h-8 bg-white/20"></div>
              <div class="text-center">
                <div
                  class="font-display text-2xl md:text-3xl text-white font-semibold"
                >
                  50<span class="text-sand-300 text-lg">+</span>
                </div>
                <div
                  class="text-[10px] md:text-xs text-white/60 mt-1"
                  data-i18n="stat_menu"
                >
                  Menü Çeşidi
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- About Section -->
        <!--<section id="about" class="w-full py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-white">
                <div class="max-w-6xl mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                        <div class="relative"><div class="relative rounded-2xl overflow-hidden"><img alt="OHANA Restaurant" class="w-full h-80 md:h-[480px] object-cover" src="https://readdy.ai/api/search-image?query=Warm%20beach%20restaurant%20interior%20with%20coral%20and%20wood%20accents%20mediterranean%20style%20elegant%20dining%20natural%20light%20sunset%20ambiance%20editorial%20photography&amp;width=800&amp;height=600&amp;seq=ohana-about&amp;orientation=landscape"><div class="absolute inset-0 bg-gradient-to-t from-coral-950/30 to-transparent"></div></div></div>
                        <div>
                            <div class="section-label" data-i18n="about_tag">Hikâyemiz</div>
                            <h2 class="section-title"><span class="block" data-i18n="about_t1">Tutkuyla</span><span class="block"><em class="text-coral-400" data-i18n="about_t2">Hizmet</em></span></h2>
                            <p class="section-text" data-i18n="about_d1">Oba sahilinin büyüleyici atmosferini tabaklarınıza taşıyoruz. Misafirperverliği bir görev değil, bir tutku olarak benimsedik.</p>
                            <blockquote class="mt-6 pl-4 border-l-2 border-coral-400 text-coral-600 italic text-sm md:text-base leading-relaxed" data-i18n="about_q">"Mavinin her tonu, lezzetin her dokusuyla yanınızdayız."</blockquote>
                            <p class="section-text mt-4" data-i18n="about_d2">Alanya'nın kalbinde hem modern hem de geleneksel bir lezzet durağı yaratma hayaliyle yola çıktık.</p>
                            <div class="mt-8"><button class="btn-outline nav-link" data-target="#reservation" data-i18n="btn_visit" data-i18n="nav_res">Bizi Ziyaret Edin</button></div>
                        </div>
                    </div>
                </div>
            </section>-->
        <section
          id="about"
          class="w-full py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-white"
        >
          <div class="max-w-6xl mx-auto">
            <div
              class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center"
            >
              <div class="relative reveal visible">
                <div class="relative rounded-2xl overflow-hidden">
                  <img
                    alt="OHANA Restaurant"
                    class="w-full h-80 md:h-[480px] object-cover"
                    src="https://readdy.ai/api/search-image?query=Warm%20beach%20restaurant%20interior%20with%20coral%20and%20wood%20accents%20mediterranean%20style%20elegant%20dining%20natural%20light%20sunset%20ambiance%20editorial%20photography&amp;width=800&amp;height=600&amp;seq=ohana-about&amp;orientation=landscape"
                  />
                  <div
                    class="absolute inset-0 bg-gradient-to-t from-coral-950/30 to-transparent"
                  ></div>
                  <div class="absolute bottom-4 left-4 right-4">
                    <div
                      class="bg-white/90 backdrop-blur-sm rounded-xl px-4 py-3 text-center"
                    >
                      <div
                        class="font-display text-sm font-semibold text-coral-950"
                       data-i18n="ft_brand">
                        OHANA BEACH RESTAURANT
                      </div>
                      <div class="text-xs text-coral-500" data-i18n="about_loc">Oba, Alanya</div>
                    </div>
                  </div>
                </div>
                <div
                  class="absolute -top-4 -right-4 md:-right-6 bg-coral-400 text-white rounded-2xl px-5 py-3 text-center reveal visible"
                >
                  <div class="font-display text-2xl font-bold">2014</div>
                  <div class="text-xs opacity-90" data-i18n="hero_est">Kuruluş</div>
                </div>
                
              </div>
              <div class="reveal visible">
                <div class="section-label" data-i18n="about_tag">Hikâyemiz</div>
                <h2 class="section-title">
                  <span class="block">Tutkuyla</span
                  ><span class="block"
                    ><em class="text-coral-400" data-i18n="about_t2">Hizmet</em></span
                  >
                </h2>
                <p class="section-text" data-i18n="about_d1">
                  Oba sahilinin büyüleyici atmosferini tabaklarınıza taşıyoruz.
                  Misafirperverliği bir görev değil, bir tutku olarak
                  benimsedik.
                </p>
                <blockquote
                  class="mt-6 pl-4 border-l-2 border-coral-400 text-coral-600 italic text-sm md:text-base leading-relaxed"
                >
                  "Mavinin her tonu, lezzetin her dokusuyla yanınızdayız."
                </blockquote>
                <p class="section-text" data-i18n="about_d2">
                  Alanya'nın kalbinde hem modern hem de geleneksel bir lezzet
                  durağı yaratma hayaliyle yola çıktık. Her geçen gün kendimizi
                  yenileyerek, yerli ve yabancı misafirlerimizin vazgeçilmez
                  adresi olmayı başardık.
                </p>
                <div class="mt-8">
                  <button class="btn-outline" data-i18n="btn_visit">Bizi Ziyaret Edin</button>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section
          id="why"
          class="w-full py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-coral-50/50"
        >
          <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12 md:mb-16 reveal visible">
              <div class="section-label" data-i18n="why_t1">Fark Yaratan</div>
              <h2 class="section-title">
                <span class="block" data-i18n="why_tag">Neden Biz?</span>
              </h2>
            </div>
            <div
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6"
            >
              <div
                class="bg-white rounded-2xl p-6 md:p-8 border border-coral-100/50 hover:border-coral-200 transition-colors reveal visible"
              >
                <div
                  class="w-12 h-12 flex items-center justify-center rounded-xl mb-5 bg-coral-100 text-coral-500"
                >
                  <i class="ri-leaf-line text-xl"></i>
                </div>
                <h3
                  class="font-display text-lg font-semibold text-coral-950 mb-2"
                 data-i18n="why_f1">
                  Tazelik &amp; Kalite
                </h3>
                <p class="text-sm text-coral-700 leading-relaxed" data-i18n="why_d1">
                  Mutfağımızda kullanılan her malzeme, mevsiminde ve en taze
                  haliyle özenle seçilir. Lezzette asla taviz vermeyiz.
                </p>
              </div>
              <div
                class="bg-white rounded-2xl p-6 md:p-8 border border-coral-100/50 hover:border-coral-200 transition-colors reveal visible"
              >
                <div
                  class="w-12 h-12 flex items-center justify-center rounded-xl mb-5 bg-sand-100 text-sand-400"
                >
                  <i class="ri-restaurant-line text-xl"></i>
                </div>
                <h3
                  class="font-display text-lg font-semibold text-coral-950 mb-2"
                 data-i18n="why_f2">
                  Zengin Menü
                </h3>
                <p class="text-sm text-coral-700 leading-relaxed" data-i18n="why_d2">
                  Dünya mutfağından seçkin lezzetler, taze deniz ürünleri ve
                  yöresel tatlarla her damak tadına hitap ediyoruz.
                </p>
              </div>
              <div
                class="bg-white rounded-2xl p-6 md:p-8 border border-coral-100/50 hover:border-coral-200 transition-colors reveal visible"
              >
                <div
                  class="w-12 h-12 flex items-center justify-center rounded-xl mb-5 bg-coral-100 text-coral-500"
                >
                  <i class="ri-sun-line text-xl"></i>
                </div>
                <h3
                  class="font-display text-lg font-semibold text-coral-950 mb-2"
                 data-i18n="why_f3">
                  Eşsiz Atmosfer
                </h3>
                <p class="text-sm text-coral-700 leading-relaxed" data-i18n="why_d3">
                  Oba sahilinin esintisi eşliğinde, gün batımını izlerken
                  yemeğinizi yiyebileceğiniz huzurlu bir ortam.
                </p>
              </div>
              <div
                class="bg-white rounded-2xl p-6 md:p-8 border border-coral-100/50 hover:border-coral-200 transition-colors reveal visible"
              >
                <div
                  class="w-12 h-12 flex items-center justify-center rounded-xl mb-5 bg-sand-100 text-sand-400"
                >
                  <i class="ri-star-line text-xl"></i>
                </div>
                <h3
                  class="font-display text-lg font-semibold text-coral-950 mb-2"
                 data-i18n="why_f4">
                  Profesyonel Hizmet
                </h3>
                <p class="text-sm text-coral-700 leading-relaxed" data-i18n="why_d4">
                  Deneyimli ekibimizle kendinizi evinizde hissetmeniz için her
                  detay titizlikle planlanır.
                </p>
              </div>
            </div>
          </div>
        </section>

        <!-- Menu Section -->
        <section
          id="menu"
          class="w-full py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-white"
        >
          <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10 md:mb-14">
              <div class="section-label" data-i18n="menu_tag">Lezzetler</div>
              <h2 class="section-title">
                <span class="block" data-i18n="menu_t1">Menümüzden</span
                ><span class="block"
                  ><em class="text-coral-400" data-i18n="menu_t2"
                    >Seçkiler</em
                  ></span
                >
              </h2>
            </div>
            <div class="mb-8">
              <div
                class="flex gap-2 overflow-x-auto no-scrollbar pb-2"
                id="menu-categories"
              >
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-400 text-white category-btn"
                  data-category="TATLILAR"
                  data-i18n="cat_0"
                >
                  TATLILAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="ÇOCUK MENÜSÜ"
                  data-i18n="cat_1"
                >
                  ÇOCUK MENÜSÜ
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="BİRALAR"
                  data-i18n="cat_2"
                >
                  BİRALAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="RAKI YENI"
                  data-i18n="cat_3"
                >
                  RAKI YENI
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="RAKI BEYLERBEYI GÖBEK"
                  data-i18n="cat_4"
                >
                  RAKI BEYLERBEYI GÖBEK
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="RAKI EFE GOLD"
                  data-i18n="cat_5"
                >
                  RAKI EFE GOLD
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="CİNLER"
                  data-i18n="cat_6"
                >
                  CİNLER
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="VODKALAR"
                  data-i18n="cat_7"
                >
                  VODKALAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="VİSKİLER"
                  data-i18n="cat_8"
                >
                  VİSKİLER
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="ROMLAR VE KONYAKLAR"
                  data-i18n="cat_9"
                >
                  ROMLAR VE KONYAKLAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="VOTKALAR"
                  data-i18n="cat_10"
                >
                  VOTKALAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="SHOTS"
                  data-i18n="cat_11"
                >
                  SHOTS
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="MARTİNİ"
                  data-i18n="cat_12"
                >
                  MARTİNİ
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="KLASİK KOKTEYLLER"
                  data-i18n="cat_13"
                >
                  KLASİK KOKTEYLLER
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="KOKTEYLLER"
                  data-i18n="cat_14"
                >
                  KOKTEYLLER
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="KIRMIZI"
                  data-i18n="cat_15"
                >
                  KIRMIZI
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="BEYAZ"
                  data-i18n="cat_16"
                >
                  BEYAZ
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="ROSE"
                  data-i18n="cat_17"
                >
                  ROSE
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="KÖPÜKLÜ"
                  data-i18n="cat_18"
                >
                  KÖPÜKLÜ
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="KAHVALTI (09:00 - 19:00)"
                  data-i18n="cat_19"
                >
                  KAHVALTI (09:00 - 19:00)
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="SANGRİA"
                  data-i18n="cat_20"
                >
                  SANGRİA
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="KAHVE / ÇAY"
                  data-i18n="cat_21"
                >
                  KAHVE / ÇAY
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="SOĞUK KAHVE"
                  data-i18n="cat_22"
                >
                  SOĞUK KAHVE
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="BAŞLANGIÇLAR VE PAYLAŞIMLIKLAR"
                  data-i18n="cat_23"
                >
                  BAŞLANGIÇLAR VE PAYLAŞIMLIKLAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="KAHVELİ KOKTEYLLER"
                  data-i18n="cat_24"
                >
                  KAHVELİ KOKTEYLLER
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="ALKOLSÜZ İÇECEKLER"
                  data-i18n="cat_25"
                >
                  ALKOLSÜZ İÇECEKLER
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="SERİNLETİCİLER"
                  data-i18n="cat_26"
                >
                  SERİNLETİCİLER
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="SALATALAR"
                  data-i18n="cat_27"
                >
                  SALATALAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="PİZZALAR"
                  data-i18n="cat_28"
                >
                  PİZZALAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="MAKARNALAR"
                  data-i18n="cat_29"
                >
                  MAKARNALAR
                </button>
                <button
                  class="flex-shrink-0 px-4 py-2.5 rounded-full text-xs md:text-sm font-medium transition-all cursor-pointer whitespace-nowrap bg-coral-50 text-coral-700 hover:bg-coral-100 category-btn"
                  data-category="ANA YEMEKLER"
                  data-i18n="cat_30"
                >
                  ANA YEMEKLER
                </button>
              </div>
            </div>
            <!-- Menu Items Container -->
            <div
              class="space-y-0 border-t border-coral-100/50"
              id="menu-items-container"
            >
              <!-- Filled by JS -->
            </div>
            <div class="text-center mt-10">
              <a
                href="https://webniva.com.tr/qr/client/menu.php?slug=ohana&id=26&lang=TR&fbclid=PAZXh0bgNhZW0CMTEAc3J0YwZhcHBfaWQMMjU2MjgxMDQwNTU4AAGnzFT4wTXc7QR4ANOjBANTRWzQ76BXqM_g2wK5oNtg4uZHsZmMbIfJvP_Fnm0_aem_YWdncwCY2dTrYKKjBVTCvEm_p2At&brid=YWdncwHaM8K1rzj32x1qMcJs29NE"
                target="_blank"
                class="btn-gold"
                data-i18n="btn_call"
                >Tam Menü İçin Arayın</a
              >
            </div>
          </div>
        </section>

        <!-- Gallery Section -->
        <section
          id="gallery"
          class="w-full py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-coral-50/30"
        >
          <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10 md:mb-14">
              <div class="section-label" data-i18n="gal_tag">Galeri</div>
              <h2 class="section-title">
                <span class="block" data-i18n="gal_t1">Göz Alıcı</span
                ><span class="block"
                  ><em class="text-coral-400" data-i18n="gal_t2"
                    >Kareler</em
                  ></span
                >
              </h2>
            </div>
            <div
              class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-3 md:gap-4"
            >
              <div
                class="relative rounded-xl overflow-hidden cursor-pointer group gallery-item aspect-[4/3] md:col-span-2 lg:col-span-1"
                data-src="https://readdy.ai/api/search-image?query=Grilled%20beef%20steak%20platter%20with%20roasted%20vegetables%20garnish%20elegant%20restaurant%20presentation%20warm%20coral%20amber%20lighting%20food%20photography&amp;width=1200&amp;height=800&amp;seq=gallery-1&amp;orientation=landscape"
              >
                <img
                  alt="Gallery 1"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Grilled%20beef%20steak%20platter%20with%20roasted%20vegetables%20garnish%20elegant%20restaurant%20presentation%20warm%20coral%20amber%20lighting%20food%20photography&amp;width=600&amp;height=400&amp;seq=gallery-1&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-coral-950/0 group-hover:bg-coral-950/30 transition-colors flex items-center justify-center"
                >
                  <i
                    class="ri-zoom-in-line text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"
                  ></i>
                </div>
              </div>
              <div
                class="relative rounded-xl overflow-hidden cursor-pointer group gallery-item aspect-[4/3]"
                data-src="https://readdy.ai/api/search-image?query=Colorful%20garden%20salad%20with%20fresh%20vegetables%20cheese%20mediterranean%20cuisine%20elegant%20presentation%20white%20plate%20food%20photography%20warm%20light&amp;width=1200&amp;height=800&amp;seq=gallery-3&amp;orientation=landscape"
              >
                <img
                  alt="Gallery 2"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Colorful%20garden%20salad%20with%20fresh%20vegetables%20cheese%20mediterranean%20cuisine%20elegant%20presentation%20white%20plate%20food%20photography%20warm%20light&amp;width=600&amp;height=400&amp;seq=gallery-3&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-coral-950/0 group-hover:bg-coral-950/30 transition-colors flex items-center justify-center"
                >
                  <i
                    class="ri-zoom-in-line text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"
                  ></i>
                </div>
              </div>
              <div
                class="relative rounded-xl overflow-hidden cursor-pointer group gallery-item aspect-[4/3]"
                data-src="https://readdy.ai/api/search-image?query=Beach%20restaurant%20terrace%20evening%20dining%20elegant%20table%20setup%20candlelight%20mediterranean%20sea%20view%20romantic%20atmosphere%20editorial%20photography&amp;width=1200&amp;height=800&amp;seq=gallery-4&amp;orientation=landscape"
              >
                <img
                  alt="Gallery 3"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Beach%20restaurant%20terrace%20evening%20dining%20elegant%20table%20setup%20candlelight%20mediterranean%20sea%20view%20romantic%20atmosphere%20editorial%20photography&amp;width=600&amp;height=400&amp;seq=gallery-4&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-coral-950/0 group-hover:bg-coral-950/30 transition-colors flex items-center justify-center"
                >
                  <i
                    class="ri-zoom-in-line text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"
                  ></i>
                </div>
              </div>

              <div
                class="relative rounded-xl overflow-hidden cursor-pointer group gallery-item aspect-[4/3]"
                data-src="./assets/gallery_6.jpg"
              >
                <img
                  alt="Gallery 6"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="./assets/gallery_6.jpg"
                />
                <div
                  class="absolute inset-0 bg-coral-950/0 group-hover:bg-coral-950/30 transition-colors flex items-center justify-center"
                >
                  <i
                    class="ri-zoom-in-line text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"
                  ></i>
                </div>
              </div>
              <div
                class="relative rounded-xl overflow-hidden cursor-pointer group gallery-item aspect-[4/3]"
                data-src="./assets/gallery_7.jpg"
              >
                <img
                  alt="Gallery 7"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="./assets/gallery_7.jpg"
                />
                <div
                  class="absolute inset-0 bg-coral-950/0 group-hover:bg-coral-950/30 transition-colors flex items-center justify-center"
                >
                  <i
                    class="ri-zoom-in-line text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"
                  ></i>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Lightbox Modal -->
        <div
          id="lightbox"
          class="fixed inset-0 bg-coral-950/95 z-[70] hidden flex-col items-center justify-center transition-opacity"
          onclick="closeLightbox()"
        >
          <button
            class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors cursor-pointer p-2"
            onclick="closeLightbox()"
          >
            <i class="ri-close-line text-3xl md:text-4xl"></i>
          </button>
          <img
            id="lightbox-img"
            class="max-w-[90%] max-h-[90%] object-contain rounded-lg shadow-2xl"
            src=""
            alt="Zoomed Image"
            onclick="event.stopPropagation()"
          />
        </div>

        <section
          id="atmosphere"
          class="w-full py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-coral-950"
        >
          <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10 md:mb-14 reveal visible">
              <div class="section-label text-sand-300" data-i18n="nav_atm">Atmosfer</div>
              <h2
                class="font-display text-3xl md:text-4xl lg:text-5xl text-white leading-tight"
              >
                <span class="block">Deniz Kenarında</span
                ><span class="block"
                  ><em class="text-sand-300" data-i18n="atm_t2">Unutulmaz Anlar</em></span
                >
              </h2>
              <p data-i18n="atm_desc"
                class="text-sm md:text-base text-white/70 max-w-2xl mx-auto mt-4 leading-relaxed"
              >
                Oba sahilinin esintisi, gün batımının altın ışıkları ve
                Akdeniz'in sonsuz mavisi… Sadece bir yemek değil, tam bir
                deneyim.
              </p>
            </div>
            <div
              class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-4 mb-10 reveal visible"
            >
              <div
                class="relative rounded-xl overflow-hidden group h-48 md:h-64"
              >
                <img
                  alt="Gün Batımı Terası"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Restaurant%20terrace%20sunset%20dining%20golden%20hour%20candlelight%20mediterranean%20sea%20view%20warm%20amber%20coral%20tones%20editorial%20lifestyle%20photography&amp;width=600&amp;height=400&amp;seq=atm-1&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-coral-950/70 via-coral-950/20 to-transparent"
                ></div>
                <div class="absolute bottom-3 left-3 right-3">
                  <div class="text-xs md:text-sm font-medium text-white" data-i18n="atm_i1">
                    Gün Batımı Terası
                  </div>
                </div>
              </div>
              <div
                class="relative rounded-xl overflow-hidden group h-48 md:h-64"
              >
                <img
                  alt="Romantik Akşamlar"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Romantic%20dinner%20table%20setup%20candlelight%20rose%20petals%20wine%20glasses%20elegant%20restaurant%20warm%20coral%20amber%20lighting%20editorial%20photography&amp;width=600&amp;height=400&amp;seq=atm-2&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-coral-950/70 via-coral-950/20 to-transparent"
                ></div>
                <div class="absolute bottom-3 left-3 right-3">
                  <div class="text-xs md:text-sm font-medium text-white" data-i18n="atm_i2">
                    Romantik Akşamlar
                  </div>
                </div>
              </div>
              <div
                class="relative rounded-xl overflow-hidden group h-48 md:h-64"
              >
                <img
                  alt="Deniz Manzarası"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Beach%20restaurant%20ocean%20view%20blue%20sea%20clear%20sky%20palm%20trees%20terrace%20mediterranean%20coast%20warm%20lighting%20editorial%20photography&amp;width=600&amp;height=400&amp;seq=atm-3&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-coral-950/70 via-coral-950/20 to-transparent"
                ></div>
                <div class="absolute bottom-3 left-3 right-3">
                  <div class="text-xs md:text-sm font-medium text-white" data-i18n="atm_i3">
                    Deniz Manzarası
                  </div>
                </div>
              </div>
              <div
                class="relative rounded-xl overflow-hidden group h-48 md:h-64"
              >
                <img
                  alt="Canlı Müzik Geceleri"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Live%20music%20evening%20at%20beach%20restaurant%20musician%20guitar%20warm%20ambient%20lighting%20coral%20tones%20crowd%20enjoying%20editorial%20lifestyle%20photography&amp;width=600&amp;height=400&amp;seq=atm-4&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-coral-950/70 via-coral-950/20 to-transparent"
                ></div>
                <div class="absolute bottom-3 left-3 right-3">
                  <div class="text-xs md:text-sm font-medium text-white" data-i18n="atm_i4">
                    Canlı Müzik Geceleri
                  </div>
                </div>
              </div>
              <div
                class="relative rounded-xl overflow-hidden group h-48 md:h-64"
              >
                <img
                  alt="Özel Bar &amp; Kokteyl"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  src="https://readdy.ai/api/search-image?query=Bar%20counter%20cocktails%20drinks%20mixology%20tropical%20beach%20bar%20warm%20coral%20amber%20lighting%20bottles%20elegant%20editorial%20photography&amp;width=600&amp;height=400&amp;seq=atm-5&amp;orientation=landscape"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-coral-950/70 via-coral-950/20 to-transparent"
                ></div>
                <div class="absolute bottom-3 left-3 right-3">
                  <div class="text-xs md:text-sm font-medium text-white" data-i18n="atm_i5">
                    Özel Bar &amp; Kokteyl
                  </div>
                </div>
              </div>
            </div>
            <div class="text-center reveal visible">
              <a class="btn-gold" href="#reservation" data-i18n="btn_res">Masa Ayırt</a>
            </div>
          </div>
        </section>

        <section
          id="reviews"
          class="w-full py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-white"
        >
          <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10 md:mb-14 reveal visible">
              <div class="section-label" data-i18n="rev_tag">Misafir Yorumları</div>
              <h2 class="section-title">
                <span class="block">Kişinin</span
                ><span class="block"
                  ><em class="text-coral-400" data-i18n="rev_t3">Güveni</em></span
                >
              </h2>
            </div>
            <div
              class="flex items-center justify-center gap-4 mb-10 md:mb-14 reveal visible"
            >
              <div
                class="font-display text-5xl md:text-6xl font-bold text-coral-950"
              >
                4.7
              </div>
              <div class="text-left">
                <div
                  class="flex items-center gap-0.5 text-sand-400 text-lg mb-1"
                >
                  <i class="ri-star-fill"></i><i class="ri-star-fill"></i
                  ><i class="ri-star-fill"></i><i class="ri-star-fill"></i
                  ><i class="ri-star-fill"></i>
                </div>
                <div class="text-sm text-coral-600" data-i18n="rev_google">
                  Google'da Değerlendirme
                </div>
                <div class="text-xs text-coral-500 mt-0.5">
                  yorum · Restoran
                </div>
              </div>
            </div>
            <div class="swiper reviews-swiper pb-10 reveal visible w-full h-[320px]">
              <div class="swiper-wrapper">
                <div class="swiper-slide h-auto">
                  <div class="bg-coral-50 rounded-2xl p-6 md:p-8 border border-coral-100/50 h-[280px] overflow-hidden flex flex-col justify-between">
                    <div>
                      <div class="flex items-center gap-0.5 text-sand-400 text-sm mb-4">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                      </div>
                      <p class="text-sm text-coral-800 leading-relaxed mb-6 italic">
                        "Oba sahilinin hemen yanında harika bir konuma sahip. Atmosferi ve manzarası tek kelimeyle büyüleyici. Yemekler, özellikle etleri harikaydı. Personel son derece ilgili."
                      </p>
                    </div>
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-full bg-coral-400 text-white flex items-center justify-center text-sm font-semibold">M</div>
                      <div>
                        <div class="text-sm font-medium text-coral-950">Mehmet K.</div>
                        <div class="text-xs text-coral-500">Google Yorumları · <span data-i18n="rev_time_1"><span data-i18n="rev_time_1">1 hafta önce</span></span></div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide h-auto">
                  <div class="bg-coral-50 rounded-2xl p-6 md:p-8 border border-coral-100/50 h-[280px] overflow-hidden flex flex-col justify-between">
                    <div>
                      <div class="flex items-center gap-0.5 text-sand-400 text-sm mb-4">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                      </div>
                      <p class="text-sm text-coral-800 leading-relaxed mb-6 italic">
                        "Absolutely amazing experience! The beachfront view is breathtaking, especially during sunset. The steaks and the seafood were cooked to perfection. Highly recommend!"
                      </p>
                    </div>
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-full bg-coral-400 text-white flex items-center justify-center text-sm font-semibold">S</div>
                      <div>
                        <div class="text-sm font-medium text-coral-950">Sarah W.</div>
                        <div class="text-xs text-coral-500">TripAdvisor · <span data-i18n="rev_time_2"><span data-i18n="rev_time_2">3 hafta önce</span></span></div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide h-auto">
                  <div class="bg-coral-50 rounded-2xl p-6 md:p-8 border border-coral-100/50 h-[280px] overflow-hidden flex flex-col justify-between">
                    <div>
                      <div class="flex items-center gap-0.5 text-sand-400 text-sm mb-4">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                      </div>
                      <p class="text-sm text-coral-800 leading-relaxed mb-6 italic">
                        "Ailemle birlikte akşam yemeği için tercih ettik ve çok memnun kaldık. Canlı müzik eşliğinde deniz manzarasına karşı harika bir akşam geçirdik. Çok başarılı."
                      </p>
                    </div>
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-full bg-coral-400 text-white flex items-center justify-center text-sm font-semibold">A</div>
                      <div>
                        <div class="text-sm font-medium text-coral-950">Ahmet Y.</div>
                        <div class="text-xs text-coral-500">Google Yorumları · <span data-i18n="rev_time_3"><span data-i18n="rev_time_3">1 ay önce</span></span></div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide h-auto">
                  <div class="bg-coral-50 rounded-2xl p-6 md:p-8 border border-coral-100/50 h-[280px] overflow-hidden flex flex-col justify-between">
                    <div>
                      <div class="flex items-center gap-0.5 text-sand-400 text-sm mb-4">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                      </div>
                      <p class="text-sm text-coral-800 leading-relaxed mb-6 italic">
                        "Mekan çok şık, menü çok zengin. Fiyatlar biraz ortalamanın üstünde ama lezzet kesinlikle buna değiyor. Personel çok güler yüzlü."
                      </p>
                    </div>
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-full bg-coral-400 text-white flex items-center justify-center text-sm font-semibold">E</div>
                      <div>
                        <div class="text-sm font-medium text-coral-950">Elif B.</div>
                        <div class="text-xs text-coral-500">Google Yorumları · <span data-i18n="rev_time_4"><span data-i18n="rev_time_4">2 gün önce</span></span></div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide h-auto">
                  <div class="bg-coral-50 rounded-2xl p-6 md:p-8 border border-coral-100/50 h-[280px] overflow-hidden flex flex-col justify-between">
                    <div>
                      <div class="flex items-center gap-0.5 text-sand-400 text-sm mb-4">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                      </div>
                      <p class="text-sm text-coral-800 leading-relaxed mb-6 italic">
                        "Harika bir deneyim! Hem gözünüze hem midenize hitap eden tabaklar var. Özellikle gün batımı manzarası muazzam."
                      </p>
                    </div>
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-full bg-coral-400 text-white flex items-center justify-center text-sm font-semibold">C</div>
                      <div>
                        <div class="text-sm font-medium text-coral-950">Caner T.</div>
                        <div class="text-xs text-coral-500">Google Yorumları · <span data-i18n="rev_time_5"><span data-i18n="rev_time_5">2 hafta önce</span></span></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-pagination"></div>
            </div>
            
            <div class="mt-4 text-center reveal visible">
              <a href="https://www.google.com/search?sca_esv=d7fcea0a1922ac53&sxsrf=ANbL-n4_N__KAojMwDds5he-ppRYI9JEzQ:1781241827340&si=AL3DRZEsmMGCryMMFSHJ3StBhOdZ2-6yYkXd_doETEE1OR-qOdugqL337razjeSzoQPoU2UjcKl_ZhwZcauGOQxVluI3lNf2yhvOXvZoIyKBNVaPewnx9RD9P27E-Ht8HUD9wNQlbOkyykDHZLC52dDm4up7H4J77Q%3D%3D&q=OHANA+BEACH+RESTAURANT+Reviews&sa=X&ved=2ahUKEwinrYLz-oCVAxXXhv0HHWizG4gQ0bkNegQIMhAF&biw=1536&bih=791&dpr=1.25" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-[#4285F4] hover:bg-[#3367D6] text-white font-semibold transition-all duration-300 shadow-md shadow-[#4285F4]/30 hover:shadow-lg hover:shadow-[#4285F4]/40">
                <i class="ri-google-fill text-xl"></i>
                Google'da Yorum Yap
              </a>
            </div>
          </div>
        </section>

        <section
          id="reservation"
          class="w-full pt-16 pb-10 md:pt-24 md:pb-16 px-4 md:px-6 lg:px-8 bg-coral-50/50"
        >
          <div
            class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16"
          >
            <div>
              <div class="section-label" data-i18n="res_tag">Rezervasyon</div>
              <h2 class="section-title">
                <span class="block" data-i18n="res_t1">Masanızı</span
                ><span class="block"
                  ><em class="text-coral-400" data-i18n="res_t2"
                    >Şimdi Ayırtın</em
                  ></span
                >
              </h2>
              <div class="mt-8 space-y-5">
                <div class="flex items-start gap-4">
                  <div
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-coral-100 text-coral-400"
                  >
                    <i class="ri-map-pin-line text-lg"></i>
                  </div>
                  <div>
                    <div
                      class="text-sm font-medium text-coral-950"
                      data-i18n="res_addr"
                    >
                      Adres
                    </div>
                    <div class="text-sm text-coral-600" data-i18n="map_addr">
                      Oba, Alanya/Antalya
                    </div>
                  </div>
                </div>
                <div class="flex items-start gap-4">
                  <div
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-coral-100 text-coral-400"
                  >
                    <i class="ri-phone-line text-lg"></i>
                  </div>
                  <div>
                    <div
                      class="text-sm font-medium text-coral-950"
                      data-i18n="res_phone"
                    >
                      Telefon
                    </div>
                    <a
                      href="tel:+905383341027"
                      class="text-sm text-coral-600 hover:text-coral-400"
                      >+90 538 334 10 27</a
                    >
                  </div>
                </div>
                <div class="flex items-start gap-4">
                  <div
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-coral-100 text-coral-400"
                  >
                    <i class="ri-time-line text-lg"></i>
                  </div>
                  <div>
                    <div
                      class="text-sm font-medium text-coral-950"
                      data-i18n="res_hours"
                    >
                      Çalışma Saatleri
                    </div>
                    <div class="text-sm text-coral-600" data-i18n="res_hours_v">
                      Her Gün Açık · 00:00'a Kadar
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div
              class="bg-white rounded-2xl p-6 pb-4 md:p-8 md:pb-6 border border-coral-100/50"
            >
              <h3
                class="font-display text-xl font-semibold text-coral-950 mb-6"
                data-i18n="form_title"
              >
                Rezervasyon Formu
              </h3>
              <form id="reservation-form">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_name_label">Adınız</label>
                    <input placeholder="Adınız"
                      data-i18n="form_name"
                      class="w-full px-4 py-2.5 rounded-lg border border-coral-200 text-sm focus:ring-2 focus:ring-coral-400/20"
                      type="text"
                      name="name"
                    />
                    <span class="error-text hidden text-red-500 text-xs mt-1" id="err-name"></span>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_phone_label">Telefon</label>
                    <input placeholder="Telefon"
                      data-i18n="form_phone"
                      class="w-full px-4 py-2.5 rounded-lg border border-coral-200 text-sm focus:ring-2 focus:ring-coral-400/20"
                      type="tel"
                      name="phone"
                      maxlength="11"
                      oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                    />
                    <span class="error-text hidden text-red-500 text-xs mt-1" id="err-phone"></span>
                  </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_date_label">Tarih</label>
                    <input class="block w-full px-4 py-2.5 rounded-lg border border-coral-200 bg-white text-sm focus:ring-2 focus:ring-coral-400/20 min-h-[44px] appearance-none"
                      type="date"
                      name="date"
                    />
                    <span class="error-text hidden text-red-500 text-xs mt-1" id="err-date"></span>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_time_label">Saat</label>
                    <input class="block w-full px-4 py-2.5 rounded-lg border border-coral-200 bg-white text-sm focus:ring-2 focus:ring-coral-400/20 min-h-[44px] appearance-none"
                      type="time"
                      name="time"
                    />
                    <span class="error-text hidden text-red-500 text-xs mt-1" id="err-time"></span>
                  </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_p1">Kişi Sayısı</label>
                    <input
                      type="text"
                      name="guests"
                      oninput="this.value = this.value.replace(/[^0-9]/g, '');" min="1"
                      placeholder="Kişi Sayısı (Örn: 2)"
                      class="w-full px-4 py-2.5 rounded-lg border border-coral-200 text-sm focus:ring-2 focus:ring-coral-400/20 min-h-[44px]"
                    />
                    <span class="error-text hidden text-red-500 text-xs mt-1" id="err-guests"></span>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_s1">Oturma Tercihi</label>
                    <select
                      name="seating" class="w-full px-4 py-2.5 rounded-lg border border-coral-200 text-sm focus:ring-2 focus:ring-coral-400/20"
                    >
                    <span class="error-text hidden text-red-500 text-xs mt-1" id="err-seating"></span>
                      <option value="" data-i18n="form_s1_opt">Seçiniz</option>
                      <option value="outdoor" data-i18n="form_s2">Dışarıda</option>
                      <option value="indoor" data-i18n="form_s3">İçeride</option>
                    </select>
                  </div>
                </div>
                <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_notes_label">Notlar (İsteğe Bağlı)</label>
                <textarea
                  name="notes"
                  rows="3"
                  placeholder="Özel isteklerinizi belirtebilirsiniz..."
                  data-i18n="form_notes"
                  class="w-full px-4 py-2.5 rounded-lg border border-coral-200 text-sm focus:ring-2 focus:ring-coral-400/20 mb-4 resize-none"
                ></textarea>
                <button
                  type="submit"
                  class="w-full py-3 bg-coral-400 text-white rounded-lg text-sm font-medium hover:bg-coral-500 cursor-pointer"
                  data-i18n="form_btn"
                >
                  Rezervasyon Yap
                </button>

              </form>
            </div>
          </div>
        </section>

        <!--<footer class="w-full bg-coral-100/30 py-12 px-4 md:px-6 lg:px-8">
                <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <div class="flex items-center gap-2 mb-4"><span class="font-display text-lg font-semibold text-coral-950">OHANA</span></div>
                        <p class="text-sm text-coral-700 leading-relaxed mb-4" data-i18n="ft_desc">Tutkuyla hizmet, lezzetle buluşan bir deneyim. Oba Alanya'da.</p>
                    </div>
                    <div>
                        <h4 class="font-display text-sm font-semibold text-coral-950 mb-4" data-i18n="ft_exp">Keşfet</h4>
                        <ul class="space-y-2.5">
                            <li><button class="nav-link text-sm text-coral-700 hover:text-coral-400 cursor-pointer" data-target="#about" data-i18n="nav_about" data-i18n="nav_about">Hakkımızda</button></li>
                            <li><button class="nav-link text-sm text-coral-700 hover:text-coral-400 cursor-pointer" data-target="#atmosphere" data-i18n="nav_atm" data-i18n="nav_atm">Atmosfer</button></li>
                            <li><button class="nav-link text-sm text-coral-700 hover:text-coral-400 cursor-pointer" data-target="#reviews" data-i18n="nav_rev" data-i18n="nav_rev">Yorumlar</button></li>
                            <li><button class="nav-link text-sm text-coral-700 hover:text-coral-400 cursor-pointer" data-target="#reservation" data-i18n="nav_res" data-i18n="nav_res">Rezervasyon</button></li>
                        </ul>
                    </div>
                </div>
            </footer>-->
        <div class="bg-coral-950 py-8 px-4 md:px-6 lg:px-8">
          <div
            class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6"
          >
            <div>
              <h3
                class="font-display text-xl md:text-2xl text-white font-semibold mb-1"
               data-i18n="map_find">
                Oba Sahilinde Bizi Bulun
              </h3>
              <p class="text-sm text-white/70" data-i18n="map_addr">Oba, Alanya/Antalya</p>
            </div>
            <a
              href="https://www.google.com/maps/search/Ohana+Beach+Restaurant+Oba+Alanya"
              target="_blank"
              rel="noopener noreferrer"
              class="btn-gold whitespace-nowrap"
              ><span data-i18n="map_btn">Haritada Göster</span> <i class="ri-arrow-right-line ml-1"></i
            ></a>
          </div>
        </div>
        

    <!-- Toast Notification -->
    <div id="toast-container" class="fixed bottom-4 right-4 z-50 flex flex-col gap-2"></div>

    <script>
    // Premium Toast Notification
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        // Setup icons and colors
        const isSuccess = type === 'success';
        const bgColor = isSuccess ? 'bg-green-50/90' : 'bg-red-50/90';
        const borderColor = isSuccess ? 'border-green-200' : 'border-red-200';
        const textColor = isSuccess ? 'text-green-800' : 'text-red-800';
        const icon = isSuccess 
            ? '<i class="ri-checkbox-circle-fill text-green-500 text-xl"></i>' 
            : '<i class="ri-error-warning-fill text-red-500 text-xl"></i>';

        toast.className = `flex items-center gap-3 px-5 py-4 rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] border ${borderColor} ${bgColor} backdrop-blur-md ${textColor} text-sm font-medium transition-all duration-500 transform translate-y-full opacity-0`;
        toast.innerHTML = `${icon} <span>${message}</span>`;
        
        container.appendChild(toast);
        
        // Animate in
        requestAnimationFrame(() => {
            setTimeout(() => {
                toast.classList.remove('translate-y-full', 'opacity-0');
            }, 10);
        });
        
        // Remove after 4 seconds
        setTimeout(() => {
            toast.classList.add('translate-y-full', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    }

    const form = document.getElementById('reservation-form');
    
    // Clear error on input
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('border-red-500');
            const errSpan = document.getElementById('err-' + this.name);
            if (errSpan) {
                errSpan.classList.add('hidden');
                errSpan.innerText = '';
            }
        });
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Reset all errors just in case
        document.querySelectorAll('.error-text').forEach(el => {
            el.classList.add('hidden');
            el.innerText = '';
        });
        inputs.forEach(el => {
            el.classList.remove('border-red-500');
        });

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerText;
        submitBtn.innerHTML = '<i class="ri-loader-4-line animate-spin inline-block mr-2"></i>Gönderiliyor...';
        submitBtn.disabled = true;

        fetch('process_reservation.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showToast(i18n[currentLang]['toast_success'] || 'Rezervasyonunuz başarıyla alındı!', 'success');
                this.reset();
            } else if (data.status === 'error') {
                showToast(i18n[currentLang]['toast_err_form'] || 'Lütfen formdaki hataları düzeltin.', 'error');
                for (const [field, message] of Object.entries(data.errors)) {
                    const errSpan = document.getElementById('err-' + field);
                    const inputField = this.querySelector(`[name="${field}"]`);
                    if (errSpan && inputField) {
                        errSpan.innerText = i18n[currentLang][message] || message;
                        errSpan.classList.remove('hidden');
                        inputField.classList.add('border-red-500');
                    }
                }
            }
        })
        .catch(err => {
            showToast(i18n[currentLang]['toast_err_server'] || 'Sunucu ile iletişim kurulamadı.', 'error');
            console.error(err);
        })
        .finally(() => {
            submitBtn.innerText = originalText;
            submitBtn.disabled = false;
        });
    });
    </script>

<?php include 'includes/footer.php'; ?>