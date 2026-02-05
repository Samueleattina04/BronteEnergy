@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <div class="hero-background">
            <div class="hero-gradient"></div>
            <div class="hero-particles" id="particles"></div>
        </div>
        <div class="container">
            <div class="row min-vh-100 align-items-center">
                <div class="col-lg-7">
                    <div class="hero-content" data-aos="fade-right" data-aos-duration="1000">
                        <span class="hero-badge">
                            <i class="bi bi-lightning-charge-fill me-2"></i>Gruppo Brontenergy
                        </span>
                        <h1 class="hero-title">
                            Soluzioni <span class="text-gradient">Energetiche</span> per il Tuo Futuro
                        </h1>
                        <p class="hero-subtitle">
                            Vendita di materiale elettrico, idraulica, termoidraulica e climatizzazione.
                            Progettazione e installazione di impianti fotovoltaici per un futuro sostenibile.
                        </p>
                        <div class="hero-buttons">
                            <a href="#servizi" class="btn btn-primary btn-lg">
                                <i class="bi bi-grid me-2"></i>I Nostri Servizi
                            </a>
                            <a href="#contatti" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-chat-dots me-2"></i>Contattaci
                            </a>
                        </div>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-number" data-count="12">0</span>
                                <span class="stat-label">Servizi</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number" data-count="25">0</span><span class="stat-plus">+</span>
                                <span class="stat-label">Anni Esperienza</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number" data-count="1000">0</span><span class="stat-plus">+</span>
                                <span class="stat-label">Clienti Soddisfatti</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-visual" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="300">
                        <div class="hero-card">
                            <div class="hero-icon-wrapper">
                                <i class="bi bi-sun-fill"></i>
                            </div>
                            <div class="hero-card-content">
                                <h3>Energia Pulita</h3>
                                <p>Soluzioni fotovoltaiche per risparmiare e rispettare l'ambiente</p>
                            </div>
                        </div>
                        <div class="hero-card hero-card-2">
                            <div class="hero-icon-wrapper">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div class="hero-card-content">
                                <h3>Sicurezza Garantita</h3>
                                <p>Sistemi di videosorveglianza e antintrusione professionali</p>
                            </div>
                        </div>
                        <div class="hero-card hero-card-3">
                            <div class="hero-icon-wrapper">
                                <i class="bi bi-house-gear-fill"></i>
                            </div>
                            <div class="hero-card-content">
                                <h3>Casa Intelligente</h3>
                                <p>Automazione e domotica per il massimo comfort</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-scroll">
            <a href="#chi-siamo" class="scroll-indicator">
                <span class="mouse">
                    <span class="wheel"></span>
                </span>
                <span class="scroll-text">Scorri</span>
            </a>
        </div>
    </section>

    <!-- Chi Siamo Section -->
    <section id="chi-siamo" class="about-section section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
                    <div class="about-image-wrapper">
                        <div class="about-image">
                            <div class="about-image-placeholder">
                                <i class="bi bi-building"></i>
                            </div>
                        </div>
                        <div class="about-experience-badge">
                            <span class="badge-number">25+</span>
                            <span class="badge-text">Anni di<br>Esperienza</span>
                        </div>
                        <div class="about-decoration"></div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <div class="about-content">
                        <span class="section-badge">Chi Siamo</span>
                        <h2 class="section-title">
                            L.S.C. Srl<br>
                            <span class="text-gradient">Gruppo Brontenergy</span>
                        </h2>
                        <p class="about-lead">
                            Siamo un'azienda leader nel settore della vendita di materiale elettrico civile e industriale,
                            con una vasta gamma di prodotti e servizi per soddisfare ogni esigenza.
                        </p>
                        <p class="about-text">
                            Da oltre 25 anni operiamo nel territorio, offrendo soluzioni complete per l'impiantistica elettrica,
                            idraulica e termoidraulica. Ci distinguiamo per la qualità dei prodotti, la competenza del nostro
                            team e l'attenzione al cliente.
                        </p>
                        <div class="about-features">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <span>Prodotti di Alta Qualità</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <span>Personale Qualificato</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <span>Assistenza Professionale</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <span>Soluzioni Personalizzate</span>
                            </div>
                        </div>
                        <a href="#contatti" class="btn btn-primary btn-lg mt-4">
                            <i class="bi bi-chat-square-text me-2"></i>Richiedi Informazioni
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="servizi" class="services-section section-padding">
        <div class="services-bg"></div>
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-badge">I Nostri Servizi</span>
                <h2 class="section-title">
                    Soluzioni Complete per<br>
                    <span class="text-gradient">Ogni Esigenza</span>
                </h2>
                <p class="section-subtitle">
                    Offriamo una vasta gamma di prodotti e servizi per l'impiantistica elettrica,
                    idraulica, termoidraulica e molto altro.
                </p>
            </div>

            <div class="row g-4">
                @foreach($services as $index => $service)
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                    <div class="service-card">
                        <div class="service-icon" style="--service-color: {{ $service['color'] }}">
                            <i class="bi {{ $service['icon'] }}"></i>
                        </div>
                        <h3 class="service-title">{{ $service['title'] }}</h3>
                        <p class="service-description">{{ $service['description'] }}</p>
                        <div class="service-hover-line" style="background: {{ $service['color'] }}"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-wrapper" data-aos="zoom-in" data-aos-duration="800">
                <div class="cta-content">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h2 class="cta-title">Hai bisogno di una consulenza?</h2>
                            <p class="cta-text">
                                Contattaci per un preventivo gratuito o per ricevere assistenza sui nostri prodotti e servizi.
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="tel:+39095693353" class="btn btn-light btn-lg">
                                <i class="bi bi-telephone-fill me-2"></i>095 693353
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contatti" class="contact-section section-padding">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-badge">Contattaci</span>
                <h2 class="section-title">
                    Siamo Qui per<br>
                    <span class="text-gradient">Aiutarti</span>
                </h2>
                <p class="section-subtitle">
                    Compila il form o contattaci direttamente. Ti risponderemo al più presto.
                </p>
            </div>

            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-7" data-aos="fade-right" data-aos-duration="800">
                    <div class="contact-form-wrapper">
                        <form id="contactForm" class="contact-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Nome e Cognome" required>
                                        <label for="name"><i class="bi bi-person me-2"></i>Nome e Cognome *</label>
                                    </div>
                                    <div class="invalid-feedback" id="name-error"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                        <label for="email"><i class="bi bi-envelope me-2"></i>Email *</label>
                                    </div>
                                    <div class="invalid-feedback" id="email-error"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Telefono">
                                        <label for="phone"><i class="bi bi-telephone me-2"></i>Telefono</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="subject" name="subject" required>
                                            <option value="" selected disabled>Seleziona...</option>
                                            <option value="Preventivo">Richiesta Preventivo</option>
                                            <option value="Informazioni">Informazioni Prodotti</option>
                                            <option value="Assistenza">Assistenza Tecnica</option>
                                            <option value="Altro">Altro</option>
                                        </select>
                                        <label for="subject"><i class="bi bi-chat-left-text me-2"></i>Oggetto *</label>
                                    </div>
                                    <div class="invalid-feedback" id="subject-error"></div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="message" name="message" placeholder="Messaggio" style="height: 150px" required></textarea>
                                        <label for="message"><i class="bi bi-pencil me-2"></i>Messaggio *</label>
                                    </div>
                                    <div class="invalid-feedback" id="message-error"></div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="privacy" name="privacy" required>
                                        <label class="form-check-label" for="privacy">
                                            Ho letto e accetto la <a href="{{ route('privacy') }}" target="_blank">Privacy Policy</a> *
                                        </label>
                                    </div>
                                    <div class="invalid-feedback" id="privacy-error"></div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100" id="submitBtn">
                                        <span class="btn-text">
                                            <i class="bi bi-send me-2"></i>Invia Messaggio
                                        </span>
                                        <span class="btn-loader d-none">
                                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Invio in corso...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div id="formAlert" class="alert mt-3 d-none" role="alert"></div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-5" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <div class="contact-info-wrapper">
                        <div class="contact-info-card">
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Indirizzo</h4>
                                    <p>{{ $companyInfo['address'] }}<br>{{ $companyInfo['city'] }}</p>
                                </div>
                            </div>
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Telefono</h4>
                                    <p>
                                        <a href="tel:+39{{ str_replace(' ', '', $companyInfo['phone']) }}">{{ $companyInfo['phone'] }}</a><br>
                                        <a href="tel:+39{{ str_replace(' ', '', $companyInfo['mobile']) }}">{{ $companyInfo['mobile'] }}</a>
                                    </p>
                                </div>
                            </div>
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Email</h4>
                                    <p><a href="mailto:{{ $companyInfo['email'] }}">{{ $companyInfo['email'] }}</a></p>
                                </div>
                            </div>
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-clock-fill"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Orari</h4>
                                    <p>Lun - Ven: 08:00 - 13:00 / 15:00 - 19:00<br>Sabato: 08:00 - 13:00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="map-wrapper mt-5" data-aos="fade-up" data-aos-duration="800">
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3152.5!2d{{ $companyInfo['lng'] }}!3d{{ $companyInfo['lat'] }}!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzfCsDQ3JzA1LjAiTiAxNMKwNTAnMDAuMCJF!5e0!3m2!1sit!2sit!4v1640000000000!5m2!1sit!2sit"
                        width="100%"
                        height="400"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Mappa L.S.C. Srl - Bronte">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
