@extends('layouts.cars')

@section('content')
    <div class="container">
        <h1>Contact Us</h1>
        <p>If you have any questions or need support, feel free to reach out to us. We're here to help!</p>

        <div class="row">
            <!-- قسم معلومات التواصل -->
            <div class="col-md-6">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <ul class="list-unstyled">
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>Phone: <a href="tel:+1234567890">+123 456 7890</a></span>
                        </li>
                        <li>
                            <i class="fab fa-whatsapp"></i>
                            <span>WhatsApp: <a href="https://wa.me/+1234567890">+123 456 7890</a></span>
                        </li>
                        <li>
                            <i class="fab fa-telegram"></i>
                            <span>Telegram: <a href="https://t.me/yourusername">@yourusername</a></span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>Email: <a href="mailto:carvindex.com@gmail.com">carvindex.com@gmail.com</a></span>
                        </li>
                    </ul>
                </div>
            </div>


        </div>
    </div>
@endsection
