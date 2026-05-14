<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Petal Plan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

 <div class="pp-wrap">
 
    <!-- Header -->
    <div class="pp-header">
      <div class="pp-logo">
        <div class="pp-logomark">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C9 2 7 5 7 8c0 2 1 3.5 3 4.5V20h4v-7.5c2-1 3-2.5 3-4.5 0-3-2-6-5-6zm-2 5.5C10 6 11 4.5 12 4.5s2 1.5 2 3c0 1.2-.6 2.2-1.5 2.8V9h-1v1.3C10.6 9.7 10 8.7 10 7.5z"/>
          </svg>
        </div>
        <div>
          <div class="pp-title">Petal Plan</div>
          <div class="pp-subtitle">Smart Finance</div>
        </div>
      </div>
      <div class="pp-greeting">Hi, <strong>Maria</strong> 👋</div>
    </div>
 
    <!-- Safe to Spend -->
    <div class="pp-safe">
      <div>
        <div class="pp-safe-label">Safe to spend</div>
        <div class="pp-safe-amount">₱12,450</div>
        <div class="pp-safe-sub">After bills · May 2025</div>
      </div>
      <div class="pp-safe-pill">₱35k salary</div>
    </div>
 
    <!-- Stat Cards -->
    <div class="pp-cards">
      <div class="pp-card danger">
        <div class="pp-card-label"><i class="ti ti-receipt"></i>Bills</div>
        <div class="pp-card-val">₱14,200</div>
        <div class="pp-card-note">Rent, utilities</div>
      </div>
      <div class="pp-card">
        <div class="pp-card-label"><i class="ti ti-shopping-bag"></i>Spent</div>
        <div class="pp-card-val">₱8,350</div>
        <div class="pp-card-note">This month</div>
      </div>
      <div class="pp-card good">
        <div class="pp-card-label"><i class="ti ti-piggy-bank"></i>Saved</div>
        <div class="pp-card-val">₱4,100</div>
        <div class="pp-card-note">Across goals</div>
      </div>
    </div>
 
    <!-- Petal Tip -->
    <div class="prompt-tip">
      <i class="ti ti-bulb"></i>
      <div class="prompt-tip-text">
        <strong>Petal tip:</strong> Skip 2 milk teas this week and you'll be <strong>3% closer</strong> to your iPhone 16 goal! 🌸
      </div>
    </div>
 
    <!-- Smart Scanner -->
    <div class="scanner-panel">
      <div class="pp-panel-head"><i class="ti ti-scan"></i>Smart scanner</div>
      <div class="scanner-inner">
        <i class="ti ti-camera"></i>
        <div class="scanner-title">Scan a bill or receipt</div>
        <div class="scanner-sub">Auto-extracts vendor, amount & date · or enter manually</div>
      </div>
    </div>
 
    <!-- Categories + Goals -->
    <div class="pp-row">
      <div class="pp-panel">
        <div class="pp-panel-head"><i class="ti ti-chart-donut"></i>Where it goes</div>
        <div class="cat-row">
          <div class="cat-dot" style="background:var(--green-600)"></div>
          <div class="cat-label">Rent</div>
          <div class="cat-bar-bg"><div class="cat-bar" style="width:70%;background:var(--green-600)"></div></div>
          <div class="cat-amt">₱10k</div>
        </div>
        <div class="cat-row">
          <div class="cat-dot" style="background:var(--green-400)"></div>
          <div class="cat-label">Food</div>
          <div class="cat-bar-bg"><div class="cat-bar" style="width:38%;background:var(--green-400)"></div></div>
          <div class="cat-amt">₱5.4k</div>
        </div>
        <div class="cat-row">
          <div class="cat-dot" style="background:#E24B4A"></div>
          <div class="cat-label">Travel</div>
          <div class="cat-bar-bg"><div class="cat-bar" style="width:18%;background:#E24B4A"></div></div>
          <div class="cat-amt">₱2.6k</div>
        </div>
        <div class="cat-row">
          <div class="cat-dot" style="background:var(--amber-400)"></div>
          <div class="cat-label">Utilities</div>
          <div class="cat-bar-bg"><div class="cat-bar" style="width:28%;background:var(--amber-400)"></div></div>
          <div class="cat-amt">₱4.2k</div>
        </div>
        <div class="cat-row">
          <div class="cat-dot" style="background:var(--gray-400)"></div>
          <div class="cat-label">Others</div>
          <div class="cat-bar-bg"><div class="cat-bar" style="width:12%;background:var(--gray-400)"></div></div>
          <div class="cat-amt">₱550</div>
        </div>
      </div>
 
      <div class="pp-panel">
        <div class="pp-panel-head"><i class="ti ti-target"></i>Savings goals</div>
        <div class="goal-item">
          <div class="goal-top">
            <div class="goal-name"><i class="ti ti-device-mobile"></i>iPhone 16</div>
            <div class="goal-pct">62%</div>
          </div>
          <div class="goal-bar-bg"><div class="goal-bar" style="width:62%"></div></div>
          <div class="goal-meta">₱31,000 of <span>₱50,000</span></div>
        </div>
        <div class="goal-item">
          <div class="goal-top">
            <div class="goal-name"><i class="ti ti-plane"></i>Palawan trip</div>
            <div class="goal-pct">28%</div>
          </div>
          <div class="goal-bar-bg"><div class="goal-bar" style="width:28%"></div></div>
          <div class="goal-meta">₱5,600 of <span>₱20,000</span></div>
        </div>
        <div class="goal-item">
          <div class="goal-top">
            <div class="goal-name"><i class="ti ti-shield"></i>Emergency</div>
            <div class="goal-pct">41%</div>
          </div>
          <div class="goal-bar-bg"><div class="goal-bar" style="width:41%"></div></div>
          <div class="goal-meta">₱41,000 of <span>₱100,000</span></div>
        </div>
        <button class="goal-add-btn"><i class="ti ti-plus"></i> Add goal</button>
      </div>
    </div>
 
    <!-- Recent Transactions -->
    <div class="recent-panel">
      <div class="pp-panel-head"><i class="ti ti-clock"></i>Recent transactions</div>
      <div class="recent-row">
        <div class="recent-icon" style="background:var(--green-50)">
          <i class="ti ti-bolt" style="color:var(--green-600)"></i>
        </div>
        <div class="recent-info">
          <div class="recent-vendor">Meralco</div>
          <div class="recent-cat">Utilities · Scanned</div>
        </div>
        <div class="recent-right">
          <div class="recent-amt">-₱2,180</div>
          <div class="recent-date">May 7</div>
        </div>
      </div>
      <div class="recent-row">
        <div class="recent-icon" style="background:var(--coral-50)">
          <i class="ti ti-coffee" style="color:var(--coral-700)"></i>
        </div>
        <div class="recent-info">
          <div class="recent-vendor">Jollibee</div>
          <div class="recent-cat">Food · Manual entry</div>
        </div>
        <div class="recent-right">
          <div class="recent-amt">-₱350</div>
          <div class="recent-date">May 6</div>
        </div>
      </div>
      <div class="recent-row">
        <div class="recent-icon" style="background:var(--amber-50)">
          <i class="ti ti-bus" style="color:var(--amber-700)"></i>
        </div>
        <div class="recent-info">
          <div class="recent-vendor">Grab</div>
          <div class="recent-cat">Travel · Scanned</div>
        </div>
        <div class="recent-right">
          <div class="recent-amt">-₱420</div>
          <div class="recent-date">May 5</div>
        </div>
      </div>
    </div>
 
    <!-- Bottom Nav -->
    <nav class="nav-bar">
      <div class="nav-item active">
        <i class="ti ti-home nav-icon"></i>
        <div class="nav-label">Home</div>
      </div>
      <div class="nav-item">
        <i class="ti ti-scan nav-icon"></i>
        <div class="nav-label">Scan</div>
      </div>
      <div class="nav-item">
        <i class="ti ti-chart-bar nav-icon"></i>
        <div class="nav-label">Analyze</div>
      </div>
      <div class="nav-item">
        <i class="ti ti-target nav-icon"></i>
        <div class="nav-label">Goals</div>
      </div>
      <div class="nav-item">
        <i class="ti ti-user nav-icon"></i>
        <div class="nav-label">Profile</div>
      </div>
    </nav>
 
  </div>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
