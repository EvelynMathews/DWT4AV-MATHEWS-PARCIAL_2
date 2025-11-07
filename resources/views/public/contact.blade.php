@extends('layouts.public')

@section('title', 'Contacto — Barcino Atelier')

@section('active-contact', 'active')

@section('content')
<section class="contact-hero">
        <div class="contact-overlay"></div>
        <div class="contact-hero-content">
            <h1 class="display-4 fw-bold mb-3">Siempre a tu servicio</h1>
        </div>
    </section>

    <div class="container contact-arch-form-container">
        <div class="contact-arch-form">
            <h2 class="contact-form-title">Contáctanos</h2>
            <form>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <input type="text" class="form-control contact-form-control form-control-lg"
                            placeholder="Nombre *" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control contact-form-control form-control-lg"
                            placeholder="Apellido *" required>
                    </div>
                </div>
                <div class="mb-4">
                    <input type="email" class="form-control contact-form-control form-control-lg" placeholder="Email *"
                        required>
                </div>
                <div class="mb-4">
                    <textarea class="form-control contact-form-control form-control-lg" rows="5"
                        placeholder="Escribe un mensaje *" required></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="custom-btn btn-primary-custom">Enviar</button>
                </div>
            </form>
        </div>
    </div>

    <section class="contact-info-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2 class="mb-3">Ven a visitarnos</h2>
                    <p class="text-muted">Estamos ubicados en el corazón de Barcelona, donde podrás ver nuestras
                        creaciones en persona y recibir asesoramiento personalizado.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h3>Dirección</h3>
                        <p>Carrer de Petritxol, 8<br>08002 Barcelona</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <h3>Horario</h3>
                        <p>Lunes a Viernes: 10:00 - 20:00<br>Sábados: 10:00 - 18:00<br>Domingos: Cerrado</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h3>Contacto</h3>
                        <p>Tel: +34 93 123 45 67<br>Email: info@barcinoatelier.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="contact-map-container">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2993.509152583111!2d2.172637276366933!3d41.38290197129815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12a4a2a6e8ae39a9%3A0x532b6d50c2c5b5ab!2sCarrer%20de%20Petritxol%2C%208%2C%20Ciutat%20Vella%2C%2008002%20Barcelona%2C%20Espa%C3%B1a!5e0!3m2!1ses!2ses!4v1725067890123!5m2!1ses!2ses"
            allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
@endsection
