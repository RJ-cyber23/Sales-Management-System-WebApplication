<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SalesPro Dashboard</title>
    <link rel="stylesheet" href="{{ asset('BootstrapUtil/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('BootstrapUtil/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('BootstrapUtil/css/style.css') }}">
</head>
<body>
    <nav class="navbar modern-navbar">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <div class="brand-logo">
                    <i class="bi bi-bar-chart-line-fill fs-4"></i>
                </div>
                <div class="brand-text">
                    <div class="h5 mb-0">SalesPro</div>
                    <small class="text-muted">Smart sales analytics</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text"><i class="bi bi-clock me-1"></i><span id="currentTime">--:--:--</span></span>
                <button id="darkModeToggle" class="btn btn-outline-secondary btn-sm" type="button">
                    <i class="bi bi-moon-fill"></i>
                </button>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4 mb-5">
        <div class="welcome-card">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-3">
                <div>
                    <h2>Level up your sales insights</h2>
                    <p>Clean, modern dashboard visuals make your numbers easier to understand. The AI assistant is ready for quick sales guidance.</p>
                </div>
                <div class="hero-chip">
                    <i class="bi bi-lightning-charge-fill"></i>
                    Built for smarter selling
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-4 col-md-6 col-12">
                <div class="stat-card">
                    <div class="card-header d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title">Total Mark Up</h5>
                            <p class="card-subtitle">Revenue growth estimate</p>
                        </div>
                        <div class="stat-icon markup-icon"><i class="bi bi-graph-up"></i></div>
                    </div>
                    <div class="card-body">
                        <div class="stat-value">₱ {{ number_format($retrieve->total_mark_up, 2) }}</div>
                        <div class="progress">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 72%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="stat-card">
                    <div class="card-header d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title">Total Cost Price</h5>
                            <p class="card-subtitle">Overall investment total</p>
                        </div>
                        <div class="stat-icon cost-icon"><i class="bi bi-cash-stack"></i></div>
                    </div>
                    <div class="card-body">
                        <div class="stat-value">₱ {{ number_format($retrieve->total_cost, 2) }}</div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 58%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="stat-card">
                    <div class="card-header d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title">Total Unit Price</h5>
                            <p class="card-subtitle">Final pricing overview</p>
                        </div>
                        <div class="stat-icon unit-icon"><i class="bi bi-tags"></i></div>
                    </div>
                    <div class="card-body">
                        <div class="stat-value">₱ {{ number_format($retrieve->total_unit_price, 2) }}</div>
                        <div class="progress">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 84%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="quick-actions mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h5 class="mb-0">AI quick prompts</h5>
                    <p class="text-muted mb-0">Tap a prompt to load the message and ask the AI faster.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button id="chatNowButton" type="button" class="btn btn-primary btn-sm">Chat with AI</button>
                    <button id="chatFocusButton" type="button" class="btn btn-outline-secondary btn-sm">Go to chat</button>
                </div>
                <div class="ai-suggestions">
                    <button type="button" class="btn btn-sm btn-outline-primary ai-prompt" data-prompt="Show me pricing optimization ideas">Pricing tips</button>
                    <button type="button" class="btn btn-sm btn-outline-success ai-prompt" data-prompt="Help me analyze markup and margin">Markup analysis</button>
                    <button type="button" class="btn btn-sm btn-outline-info ai-prompt" data-prompt="What can I do to lower my cost price?">Cost advice</button>
                    <button type="button" class="btn btn-sm btn-outline-warning ai-prompt" data-prompt="Suggest improvement areas for my sales dashboard">Dashboard help</button>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="stat-card p-4">
                    <h5 class="card-title">Dashboard summary</h5>
                    <p class="text-muted">Your dashboard now shows clear metrics and an AI assistant that stays easy to access. Keep the layout clean while using the chat to explore your sales numbers.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="salesChatWidget" class="chat-widget collapsed">
        <div class="card chat-card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-1">Mambo AI Assistant</h5>
                    <small class="text-muted">Sales support</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark">Online</span>
                    <button id="chatToggle" type="button" class="btn btn-sm btn-light chat-toggle-btn" aria-expanded="false" aria-label="Toggle chat">
                        <i class="bi bi-dash-lg"></i>
                    </button>
                </div>
            </div>
            <div class="card-body bg-light">
                <div class="chat-message mb-3">
                    <strong>AI:</strong> Welcome! Ask me about Products.
                </div>
            </div>
            <div class="card-footer bg-white border-top-0">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Type a message...">
                    <button class="btn btn-primary" type="button"><i class="bi bi-send-fill"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script src="/js/app.js"></script>
    <script src="{{ asset('BootstrapUtil/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('BootstrapUtil/js/app.js') }}"></script>
</body>
</html>