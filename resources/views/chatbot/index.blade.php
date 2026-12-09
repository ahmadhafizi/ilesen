<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MPS Bot – Pembantu Pelesenan Pintar</title>

    {{-- Stylesheets --}}
    <link rel="icon" sizes="16x16" href="{{ asset('/images/logo-sm.png') }}">
    <link rel="stylesheet" href="{{ asset('css/mpsbot.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container" id="appContainer">
        <!-- Landing State -->
        <div class="landing-state" id="landingState">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <div class="logo">
                        <img src="{{ asset('images/logo-mps-white-outline.png') }}" style="height: 48px; width: 48px">
                    </div>
                    <div class="header-title">
                        <h1>MPS Bot</h1>
                        <p>Pembantu Pelesenan Pintar</p>
                    </div>
                </div>
                <button class="btn-close" id="btnClose">
                    <i class="fas fa-times"></i>
                    <span>Tutup</span>
                </button>
            </header>

            <!-- Hero Section -->
            <section class="hero">
                <div class="hero-icon">
                    <img src="{{ asset('images/chatbot.png') }}" style="height: 100px; width: 100px">
                </div>
                <h2 class="hero-title">
                    <i class="fas fa-comments"></i>
                    MPS Bot
                </h2>
                <h3 class="hero-headline" style="display: none;">
                    Pembantu AI Pelesesan Perniagaan & Penjaja
                </h3>
                <div class="hero-description" style="display: none;">
                    <p>Tanya apa-apa tentang lesen Majlis Perbandaran Selayang.</p>
                    <p>Jawapan segera, tepat & rasmi — 24/7.</p>
                </div>

                <!-- Robot Illustration with Speech Bubbles -->
                <div class="robot-container" style="display: none;">
                    <div class="robot-illustration">
                        <div class="robot-body">
                            <div class="robot-head">
                                <div class="robot-eye robot-eye-left"></div>
                                <div class="robot-eye robot-eye-right"></div>
                                <div class="robot-antenna">
                                    <div class="antenna-ball"></div>
                                </div>
                                <div class="robot-smile"></div>
                            </div>
                            <div class="robot-torso"></div>
                        </div>
                        <div class="robot-waves">
                            <div class="wave wave1"></div>
                            <div class="wave wave2"></div>
                            <div class="wave wave3"></div>
                        </div>
                    </div>

                    <!-- Floating Speech Bubbles -->
                    <div class="speech-bubble bubble-1">
                        <i class="fas fa-money-bill-wave"></i>
                        Ada deposit?
                    </div>
                    <div class="speech-bubble bubble-2">
                        <i class="fas fa-id-card"></i>
                        Perlu pamer lesen?
                    </div>
                    <div class="speech-bubble bubble-3">
                        <i class="fas fa-ban"></i>
                        Boleh batal lesen?
                    </div>
                </div>

                <!-- Council Logo -->
                <div class="council-logo" style="display: none;">
                    <div class="council-emblem">
                        <img src="{{ asset('images/logo-mps-white-outline.png') }}" style="height: 48px; width: 48px">
                    </div>
                    <p>Majlis Perbandaran Selayang</p>
                </div>
            </section>

            <!-- Main Input -->
            <div class="main-input-container">
                <div class="input-wrapper">
                    <div class="input-icon">
                        <i class="fas fa-comment-dots"></i>
                    </div>
                    <div class="input-content">
                        <input
                            type="text"
                            id="mainInput"
                            class="main-input"
                            placeholder="Taip soalan anda di sini…"
                            autocomplete="off"
                        >
                        <p class="input-hint">
                            <span>Contoh:</span> Perlu deposit untuk lesen penjaja?
                        </p>
                    </div>
                    <button class="btn-send" id="btnSend">
                        <i class="fas fa-paper-plane"></i>
                        <span>Hantar</span>
                    </button>
                </div>
            </div>

            <!-- Soalan Popular -->
            <section class="popular-questions">
                <h3 class="section-title">Soalan Popular</h3>
                <div class="questions-grid">
                    <button class="question-card card-1" data-question="Boleh batal lesen?">
                        <div class="card-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="card-text">Boleh batal lesen?</div>
                    </button>
                    <button class="question-card card-2" data-question="Ada deposit?">
                        <div class="card-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="card-text">Ada deposit?</div>
                    </button>
                    <button class="question-card card-3" data-question="Perlukah pamer lesen?">
                        <div class="card-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="card-text">Perlukah pamer lesen?</div>
                    </button>
                    <button class="question-card card-4" data-question="Tempoh proses & kelulusan">
                        <div class="card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="card-text">Tempoh proses & kelulusan</div>
                    </button>
                    <button class="question-card card-5" data-question="Pembaharuan & pembatalan">
                        <div class="card-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <div class="card-text">Pembaharuan & pembatalan</div>
                    </button>
                    <button class="question-card card-6" data-question="Maklumat lanjut">
                        <div class="card-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <div class="card-text">Maklumat lanjut</div>
                    </button>
                </div>
            </section>

            <!-- Footer Info -->
            <footer class="landing-footer">
                <div class="footer-info" style="display: none;">
                    <h4>MPS Bot Boleh Membantu Anda Dalam:</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <i class="fas fa-landmark"></i>
                            <span>Majlis Perbandaran Selayang</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Data selamat</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-comments"></i>
                            <span>Jawapan rasmi</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-coins"></i>
                            <span>Untuk kemudahan peniaga & penjaja</span>
                        </div>
                    </div>
                </div>
                <p class="copyright">
                    © {{ date('Y') }} Majlis Perbandaran Selayang<br>
                    <span>Sebahagian daripada inisiatif i-Lesen</span>
                </p>
            </footer>
        </div>

        <!-- Chat State -->
        <div class="chat-state" id="chatState" style="display: none;">
            <!-- Chat Header -->
            <header class="chat-header">
                <div class="chat-header-left">
                    <button class="btn-back" id="btnBack">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <div class="chat-bot-info">
                        <div class="bot-avatar" style="background: white !important;">
                            <img src="{{ asset('images/chatbot.png') }}" style="height: 40px; width: 40px">
                        </div>
                        <div class="bot-details">
                            <h3>MPS Bot</h3>
                            <p class="bot-status">
                                <span class="status-dot"></span>
                                Dalam Talian
                            </p>
                        </div>
                    </div>
                </div>
                <button class="btn-close-chat" id="btnCloseChat">
                    <i class="fas fa-times"></i>
                </button>
            </header>

            <!-- Messages Container -->
            <div class="messages-container" id="messagesContainer">
                <div class="messages-scroll" id="messagesScroll">
                    <div class="chat-welcome">
                        <div class="welcome-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <p>Hai! Saya MPS Bot. Tanya saya apa-apa tentang lesen Majlis Perbandaran Selayang.</p>
                    </div>
                </div>
            </div>

            <!-- Quick Reply Chips -->
            <div class="quick-replies" id="quickReplies">
                <div class="quick-replies-scroll">
                    <button class="quick-reply-chip" data-question="Boleh batal lesen?">
                        <i class="fas fa-times-circle"></i>
                        Boleh batal lesen?
                    </button>
                    <button class="quick-reply-chip" data-question="Ada deposit?">
                        <i class="fas fa-money-bill-wave"></i>
                        Ada deposit?
                    </button>
                    <button class="quick-reply-chip" data-question="Perlukah pamer lesen?">
                        <i class="fas fa-id-card"></i>
                        Perlukah pamer lesen?
                    </button>
                    <button class="quick-reply-chip" data-question="Tempoh proses & kelulusan">
                        <i class="fas fa-clock"></i>
                        Tempoh proses
                    </button>
                    <button class="quick-reply-chip" data-question="Pembaharuan & pembatalan">
                        <i class="fas fa-sync-alt"></i>
                        Pembaharuan
                    </button>
                    <button class="quick-reply-chip" data-question="Maklumat lanjut">
                        <i class="fas fa-rocket"></i>
                        Maklumat lanjut
                    </button>
                </div>
            </div>

            <!-- Chat Input -->
            <div class="chat-input-container">
                <div class="chat-input-wrapper">
                    <input
                        type="text"
                        id="chatInput"
                        class="chat-input"
                        placeholder="Taip soalan anda…"
                        autocomplete="off"
                    >
                    <button class="btn-send-chat" id="btnSendChat">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script src="{{ asset('js/mpsbot.js') }}"></script>
</body>
</html>
