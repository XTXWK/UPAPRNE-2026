<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>FEUPA 2026 · Eleitos</title>
  <link rel="icon" href="../img/logo/FEUPA2026.png" type="image/x-icon">
  <meta name="description" content="FEUPA 2026 — 3 dias de adoração, palavra e comunhão. Participe!" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* ===== RESET E VARIÁVEIS ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f0f5ff;
      color: #0a1a3a;
      overflow-x: hidden;
    }
    :root {
      --azul-profundo: #014264;
      --azul-vivo: #1e6b9e;
      --azul-claro: #d4e2fc;
      --dourado: #f5b81b;
      --amarelo-suave: #f9e57c;
      --branco: #ffffff;
      --cinza-claro: #f8faff;
      --sombra: 0 20px 40px rgba(1, 66, 100, 0.15);
    }

    /* ===== NAVBAR ===== */
    .nav {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      padding: 0.6rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(1, 66, 100, 0.85);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 2px solid rgba(245, 184, 27, 0.2);
      z-index: 999;
      transition: all 0.3s ease;
      animation: fadeDown 0.8s ease-out;
    }
    .nav.scrolled {
      background: rgba(1, 66, 100, 0.95);
      box-shadow: 0 8px 28px rgba(0, 0, 0, 0.25);
    }
    .nav .container.wrap {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      flex-shrink: 0;
    }
    .brand .logo {
      height: 44px;
      width: auto;
      filter: drop-shadow(0 0 8px rgba(245, 184, 27, 0.2));
      transition: 0.3s;
    }
    .brand .logo:hover {
      filter: drop-shadow(0 0 16px rgba(245, 184, 27, 0.5));
    }
    .brand .logo2 {
      height: 40px;
      width: auto;
    }

    /* Links de navegação */
    .nav-links {
      display: flex;
      gap: 2rem;
      list-style: none;
      align-items: center;
      margin: 0;
      padding: 0;
    }
    .nav-links li a {
      color: rgba(255, 255, 255, 0.85);
      text-decoration: none;
      font-weight: 500;
      font-size: 0.95rem;
      transition: 0.25s;
      position: relative;
      white-space: nowrap;
    }
    .nav-links li a::after {
      content: '';
      position: absolute;
      bottom: -6px;
      left: 0;
      width: 0%;
      height: 2.5px;
      background: var(--dourado);
      transition: 0.3s;
      box-shadow: 0 0 12px var(--dourado);
    }
    .nav-links li a:hover {
      color: var(--branco);
    }
    .nav-links li a:hover::after {
      width: 100%;
    }

    /* Ícone YouTube */
    .youtube-nav-icon {
      display: flex;
      align-items: center;
      margin: 0 0.5rem;
    }
    .youtube-nav-icon svg {
      width: 28px;
      height: 28px;
      transition: 0.3s;
      display: block;
    }
    .youtube-nav-icon svg:hover {
      transform: scale(1.1);
      filter: drop-shadow(0 0 12px rgba(255, 0, 0, 0.6));
    }

    /* Botão Inscreva-se */
    .btn-inscricao {
      background: var(--dourado);
      color: var(--azul-profundo);
      padding: 0.5rem 1.6rem;
      border-radius: 40px;
      font-weight: 700;
      text-decoration: none;
      transition: 0.3s;
      box-shadow: 0 4px 14px rgba(245, 184, 27, 0.4);
      animation: pulseButton 2s infinite ease-in-out;
      border: none;
      cursor: pointer;
      font-size: 0.95rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
    }
    @keyframes pulseButton {
      0% { box-shadow: 0 4px 14px rgba(245, 184, 27, 0.4); }
      50% { box-shadow: 0 4px 30px rgba(245, 184, 27, 0.8), 0 0 60px rgba(245, 184, 27, 0.2); }
      100% { box-shadow: 0 4px 14px rgba(245, 184, 27, 0.4); }
    }
    .btn-inscricao:hover {
      transform: scale(1.05);
      background: #fcd34d;
      box-shadow: 0 6px 40px rgba(245, 184, 27, 0.9);
      color: #0a1a3a;
      animation: none;
    }

    /* Menu hambúrguer (mobile) */
    .menu-toggle {
      display: none;
      flex-direction: column;
      gap: 5px;
      background: transparent;
      border: none;
      cursor: pointer;
      padding: 4px 0;
      z-index: 1000;
    }
    .menu-toggle span {
      display: block;
      width: 28px;
      height: 3px;
      background: var(--branco);
      border-radius: 4px;
      transition: 0.3s;
    }
    .menu-toggle.active span:nth-child(1) {
      transform: rotate(45deg) translate(5px, 6px);
    }
    .menu-toggle.active span:nth-child(2) {
      opacity: 0;
    }
    .menu-toggle.active span:nth-child(3) {
      transform: rotate(-45deg) translate(5px, -6px);
    }

    /* ===== RESPONSIVO NAVBAR ===== */
    @media (max-width: 850px) {
      .nav {
        padding: 0.6rem 1.2rem;
      }
      .menu-toggle {
        display: flex;
        order: 3;
        margin-left: 0.5rem;
      }
      /* Esconder links e botão no desktop, mostrar no menu mobile */
      .nav-links {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        flex-direction: column;
        background: rgba(1, 66, 100, 0.98);
        backdrop-filter: blur(12px);
        padding: 1.5rem 0 2rem;
        gap: 1.2rem;
        clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
        transition: clip-path 0.4s ease;
        border-bottom: 2px solid var(--dourado);
        z-index: 999;
        align-items: center;
      }
      .nav-links.open {
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
      }
      .nav-links li a {
        font-size: 1.1rem;
        padding: 0.2rem 0;
        white-space: normal;
      }
      /* Esconder o botão na versão desktop, ele será exibido dentro do menu */
      .btn-inscricao-desktop {
        display: none;
      }
      /* Exibir o botão dentro do menu mobile */
      .btn-inscricao-mobile {
        display: inline-flex;
        margin-top: 0.5rem;
        padding: 0.6rem 2rem;
        font-size: 1rem;
        animation: none; /* desativa pulsação em mobile */
      }
      /* Ajustar ordem dos elementos */
      .brand {
        order: 1;
      }
      .youtube-nav-icon {
        order: 2;
        margin: 0 0.3rem;
      }
      .menu-toggle {
        order: 3;
      }
      .btn-inscricao-desktop {
        display: none;
      }
      .nav-links .btn-inscricao-mobile {
        display: inline-flex;
      }
    }

    @media (min-width: 851px) {
      /* No desktop, mostrar o botão ao lado dos links */
      .btn-inscricao-desktop {
        display: inline-flex;
      }
      .btn-inscricao-mobile {
        display: none !important;
      }
      .youtube-nav-icon {
        order: 0;
      }
      .btn-inscricao-desktop {
        order: 1;
        margin-left: 0.5rem;
      }
      .nav-links {
        order: 0;
      }
    }

    /* ===== BANNER PRINCIPAL (com profundidade) ===== */
    .banner {
      position: relative;
      width: 100%;
      height: 100vh;
      overflow: hidden;
      background-color: var(--azul-profundo);
      margin-top: 0;
    }
    .banner .banner-mobile {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      position: relative;
      z-index: 0;
      will-change: transform;
      transition: transform 0.08s ease-out;
      transform: scale(1.02);
    }
    .banner::after {
      content: '';
      position: absolute;
      inset: 0;
      z-index: 1;
      background: radial-gradient(ellipse at center, transparent 45%, rgba(1, 66, 100, 0.7) 100%);
      pointer-events: none;
    }
    .banner .light-ray {
      position: absolute;
      inset: 0;
      z-index: 1;
      background: linear-gradient(135deg, rgba(245, 184, 27, 0.05) 0%, transparent 40%, rgba(245, 184, 27, 0.08) 80%);
      animation: lightSweep 12s infinite linear;
      pointer-events: none;
      mix-blend-mode: overlay;
    }
    @keyframes lightSweep {
      0% { transform: translateX(-100%) rotate(25deg); }
      100% { transform: translateX(200%) rotate(25deg); }
    }
    .particles-banner {
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      overflow: hidden;
    }
    .particle-b {
      position: absolute;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(245, 184, 27, 0.2) 0%, transparent 70%);
      animation: floatParticle linear infinite alternate;
      will-change: transform;
    }
    .particle-b:nth-child(1) { width: 140px; height: 140px; top: 5%; left: 2%; animation-duration: 20s; }
    .particle-b:nth-child(2) { width: 90px; height: 90px; bottom: 10%; right: 5%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); animation-duration: 25s; animation-delay: 1.5s; }
    .particle-b:nth-child(3) { width: 220px; height: 220px; top: 45%; left: 55%; background: radial-gradient(circle, rgba(245,184,27,0.07) 0%, transparent 70%); animation-duration: 28s; animation-delay: 0.8s; }
    .particle-b:nth-child(4) { width: 70px; height: 70px; bottom: 25%; left: 15%; background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%); animation-duration: 16s; animation-delay: 2.5s; }
    .particle-b:nth-child(5) { width: 180px; height: 180px; top: 10%; right: 20%; background: radial-gradient(circle, rgba(245,184,27,0.09) 0%, transparent 70%); animation-duration: 22s; animation-delay: 0.3s; }
    .particle-b:nth-child(6) { width: 50px; height: 50px; top: 70%; left: 80%; background: radial-gradient(circle, rgba(245,184,27,0.25) 0%, transparent 70%); animation-duration: 14s; animation-delay: 1s; }
    .particle-b:nth-child(7) { width: 100px; height: 100px; top: 20%; left: 40%; background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%); animation-duration: 19s; animation-delay: 2s; }
    @keyframes floatParticle {
      0% { transform: translate(0,0) scale(1) rotate(0deg); }
      100% { transform: translate(50px,-50px) scale(1.3) rotate(12deg); }
    }

    /* ===== CONTADOR REGRESSIVO ===== */
    .countdown-container {
      background: var(--azul-profundo);
      padding: 1.5rem 0;
      border-bottom: 3px solid var(--dourado);
      text-align: center;
    }
    .countdown-title {
      color: var(--amarelo-suave);
      font-size: 1.2rem;
      font-weight: 700;
      letter-spacing: 2px;
      margin-bottom: 0.8rem;
    }
    .countdown-grid {
      display: flex;
      justify-content: center;
      gap: 2rem;
    }
    .countdown-item {
      background: rgba(255,255,255,0.05);
      padding: 0.5rem 1.2rem;
      border-radius: 12px;
      backdrop-filter: blur(4px);
      min-width: 70px;
    }
    .countdown-number {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--branco);
      line-height: 1.2;
    }
    .countdown-label {
      font-size: 0.7rem;
      text-transform: uppercase;
      color: var(--amarelo-suave);
      letter-spacing: 1px;
    }

    /* ===== HERO ===== */
    .hero {
      padding: 4rem 2rem;
      background: var(--cinza-claro);
    }
    .hero .container.grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      max-width: 1200px;
      margin: 0 auto;
      align-items: center;
    }
    .hero-content .tag {
      display: inline-block;
      background: rgba(245,184,27,0.15);
      padding: 0.2rem 1.5rem;
      border-radius: 40px;
      font-weight: 600;
      font-size: 0.85rem;
      color: var(--azul-vivo);
      letter-spacing: 1px;
      margin-bottom: 1rem;
    }
    .hero-content h1 {
      font-size: 2.8rem;
      font-weight: 800;
      color: var(--azul-profundo);
      line-height: 1.2;
      margin-bottom: 0.8rem;
    }
    .hero-content .lead {
      font-size: 1.1rem;
      color: #1e3a6b;
      margin-bottom: 1.2rem;
      line-height: 1.6;
    }
    .kpi {
      display: flex;
      flex-wrap: wrap;
      gap: 0.6rem;
      margin-bottom: 1.2rem;
    }
    .pill {
      background: var(--branco);
      padding: 0.3rem 1.2rem;
      border-radius: 40px;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--azul-vivo);
      border: 1px solid rgba(30,75,138,0.08);
      box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .hero-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 1.5rem;
    }
    .btn-primary {
      background: var(--dourado);
      color: var(--azul-profundo);
      border: none;
      padding: 0.9rem 2.8rem;
      border-radius: 60px;
      font-weight: 700;
      font-size: 1.1rem;
      transition: 0.3s;
      cursor: pointer;
      box-shadow: 0 8px 28px rgba(245,184,27,0.35);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }
    .btn-primary:hover {
      transform: translateY(-4px) scale(1.02);
      background: #fcd34d;
      box-shadow: 0 14px 36px rgba(245,184,27,0.5);
    }
    .btn-ghost {
      background: transparent;
      border: 2px solid var(--azul-vivo);
      color: var(--azul-vivo);
      padding: 0.9rem 2.8rem;
      border-radius: 60px;
      font-weight: 600;
      font-size: 1.1rem;
      transition: 0.3s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }
    .btn-ghost:hover {
      background: var(--azul-vivo);
      color: var(--branco);
      transform: translateY(-4px);
    }
    .hero-card {
      background: var(--branco);
      border-radius: 28px;
      padding: 2rem;
      box-shadow: var(--sombra);
      border: 1px solid rgba(245,184,27,0.1);
    }
    .hero-card .tag {
      display: inline-block;
      background: rgba(245,184,27,0.12);
      padding: 0.2rem 1.2rem;
      border-radius: 40px;
      font-weight: 600;
      font-size: 0.8rem;
      color: var(--azul-vivo);
      letter-spacing: 1px;
      margin-bottom: 0.8rem;
    }
    .hero-card h3 {
      font-size: 1.4rem;
      color: var(--azul-profundo);
      margin-bottom: 0.8rem;
    }
    .hero-card .avatar img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid var(--dourado);
      margin-bottom: 0.6rem;
    }
    .hero-card small {
      color: #2d4f7a;
      font-size: 0.9rem;
    }

    /* ===== SEÇÃO SOBRE ===== */
    #sobre {
      padding: 4rem 2rem;
      background: var(--branco);
    }
    #sobre .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    .section-title {
      text-align: center;
      margin-bottom: 2.5rem;
    }
    .section-title h2 {
      font-size: 2.4rem;
      color: var(--azul-profundo);
      margin-bottom: 0.3rem;
    }
    .section-title .tag {
      display: inline-block;
      background: rgba(245,184,27,0.15);
      padding: 0.2rem 1.5rem;
      border-radius: 40px;
      font-weight: 600;
      font-size: 0.85rem;
      color: var(--azul-vivo);
      letter-spacing: 1px;
    }
    .grid-3 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
    }
    .card {
      background: var(--cinza-claro);
      padding: 2rem 1.5rem;
      border-radius: 28px;
      box-shadow: 0 12px 28px rgba(10,38,71,0.06);
      border: 1px solid rgba(30,75,138,0.04);
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-6px);
      border-color: var(--dourado);
      box-shadow: 0 24px 40px rgba(10,38,71,0.1);
    }
    .card h3 {
      color: var(--azul-profundo);
      font-size: 1.4rem;
      margin-bottom: 0.8rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .card p {
      color: #2d4f7a;
      line-height: 1.7;
      font-size: 0.95rem;
    }
    .card i {
      color: var(--dourado);
      font-size: 1.8rem;
    }

    /* ===== COORDENAÇÃO (carrossel) ===== */
    #coordenacao {
      padding: 4rem 2rem;
      background: var(--cinza-claro);
    }
    #coordenacao .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    .coordenacao-carousel {
      position: relative;
      overflow: hidden;
      border-radius: 28px;
      background: var(--branco);
      box-shadow: var(--sombra);
    }
    .carousel-container {
      position: relative;
      overflow: hidden;
    }
    .carousel-track {
      display: flex;
      transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .carousel-item {
      min-width: 33.333%;
      padding: 1rem;
    }
    @media (max-width: 767px) {
      .carousel-item { min-width: 100%; }
    }
    @media (min-width: 768px) and (max-width: 1023px) {
      .carousel-item { min-width: 50%; }
    }
    .coordenacao-card {
      background: var(--branco);
      border-radius: 24px;
      padding: 1.5rem;
      text-align: center;
      border: 1px solid rgba(245,184,27,0.08);
      transition: 0.3s;
    }
    .coordenacao-card:hover {
      border-color: var(--dourado);
      transform: scale(1.02);
    }
    .coordenacao-image img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid var(--dourado);
      margin-bottom: 1rem;
    }
    .coordenacao-info h4 {
      font-size: 1.1rem;
      color: var(--azul-profundo);
      font-weight: 700;
    }
    .coordenacao-cargo {
      font-size: 0.9rem;
      color: var(--azul-vivo);
      font-weight: 600;
    }
    .coordenacao-igreja {
      font-size: 0.8rem;
      color: #2d4f7a;
      margin-top: 0.3rem;
    }
    .carousel-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: var(--azul-vivo);
      color: var(--branco);
      border: none;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      font-size: 1.2rem;
      cursor: pointer;
      z-index: 5;
      transition: 0.3s;
      box-shadow: 0 4px 14px rgba(30,75,138,0.25);
    }
    .carousel-btn:hover {
      background: var(--dourado);
      color: var(--azul-profundo);
      transform: translateY(-50%) scale(1.08);
    }
    .carousel-btn-prev { left: 10px; }
    .carousel-btn-next { right: 10px; }
    .carousel-indicators {
      display: flex;
      justify-content: center;
      gap: 0.8rem;
      padding: 1rem 0;
    }
    .indicator {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: rgba(30,75,138,0.2);
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }
    .indicator.active {
      background: var(--dourado);
      transform: scale(1.2);
      box-shadow: 0 0 16px rgba(245,184,27,0.4);
    }

    /* ===== PROGRAMAÇÃO ===== */
    #programacao {
      padding: 4rem 2rem;
      background: var(--branco);
    }
    #programacao .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    .schedule {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 2rem;
    }
    .day {
      background: var(--cinza-claro);
      border-radius: 28px;
      padding: 1.5rem 1.2rem;
      box-shadow: 0 8px 24px rgba(1,66,100,0.04);
      border: 1px solid rgba(30,75,138,0.04);
      transition: 0.3s;
    }
    .day:hover {
      border-color: var(--dourado);
      transform: translateY(-4px);
    }
    .day h3 {
      font-size: 1.3rem;
      color: var(--azul-profundo);
      border-bottom: 2px solid var(--dourado);
      padding-bottom: 0.5rem;
      margin-bottom: 1rem;
    }
    .slot {
      display: flex;
      gap: 1rem;
      padding: 0.6rem 0;
      border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .slot:last-child { border-bottom: none; }
    .slot .time {
      font-weight: 700;
      color: var(--azul-vivo);
      min-width: 60px;
      font-size: 0.85rem;
    }
    .slot .title { font-weight: 600; color: var(--azul-profundo); }
    .slot .speaker { font-size: 0.8rem; color: #4a6a8f; }

    /* ===== IGREJAS JURISDICIONADAS ===== */
    #palestrantes {
      padding: 4rem 2rem;
      background: var(--cinza-claro);
    }
    #palestrantes .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    .speakers {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 2rem;
    }
    .speakers .card {
      background: var(--branco);
      padding: 1.5rem;
      border-radius: 28px;
      text-align: center;
      box-shadow: 0 8px 24px rgba(1,66,100,0.04);
    }
    .speakers .card h4 {
      color: var(--azul-profundo);
      font-size: 1.2rem;
      margin-top: 0.8rem;
    }
    .speakers .card p {
      font-size: 0.9rem;
      color: #2d4f7a;
    }
    .avatar-carousel {
      position: relative;
      overflow: hidden;
      border-radius: 20px;
      margin-bottom: 0.8rem;
    }
    .avatar-track {
      display: flex;
      transition: transform 0.4s ease;
    }
    .avatar-slide {
      min-width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .avatar-slide img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--dourado);
      margin: 0 auto;
    }
    .avatar-navigation {
      display: flex;
      justify-content: center;
      gap: 0.5rem;
      margin-top: 0.5rem;
    }
    .avatar-nav-btn {
      background: var(--azul-vivo);
      color: var(--branco);
      border: none;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 0.8rem;
      transition: 0.3s;
    }
    .avatar-nav-btn:hover {
      background: var(--dourado);
      color: var(--azul-profundo);
    }
    .avatar-indicators {
      display: flex;
      justify-content: center;
      gap: 0.4rem;
      margin-top: 0.5rem;
    }
    .avatar-indicator {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: rgba(30,75,138,0.2);
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }
    .avatar-indicator.active {
      background: var(--dourado);
      transform: scale(1.2);
    }

    /* ===== LOCALIZAÇÃO ===== */
    .location-section {
      padding: 4rem 2rem;
      background: var(--branco);
    }
    .location-section .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    .location-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2.5rem;
      align-items: start;
    }
    .location-card {
      background: var(--cinza-claro);
      border-radius: 28px;
      padding: 2rem;
      box-shadow: var(--sombra);
    }
    .location-card h3 {
      font-size: 1.8rem;
      color: var(--azul-profundo);
      margin-bottom: 1.5rem;
    }
    .info-item {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.2rem;
    }
    .info-icon {
      width: 40px;
      height: 40px;
      background: rgba(245,184,27,0.15);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--azul-vivo);
      font-size: 1.2rem;
      flex-shrink: 0;
    }
    .info-content h5 { font-weight: 700; color: var(--azul-profundo); font-size: 0.95rem; }
    .info-content p { color: #2d4f7a; font-size: 0.9rem; }
    .action-buttons {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      margin-top: 1.5rem;
    }
    .btn-map {
      padding: 0.7rem 1.8rem;
      border-radius: 40px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: 0.3s;
    }
    .btn-primary-map { background: var(--azul-vivo); color: var(--branco); }
    .btn-primary-map:hover { background: var(--azul-profundo); transform: translateY(-2px); }
    .btn-outline-map { border: 2px solid var(--azul-vivo); color: var(--azul-vivo); }
    .btn-outline-map:hover { background: var(--azul-vivo); color: var(--branco); }
    .map-responsive {
      width: 100%;
      min-height: 350px;
      border-radius: 28px;
      overflow: hidden;
      box-shadow: var(--sombra);
    }
    .map-responsive iframe {
      width: 100%;
      height: 100%;
      min-height: 350px;
      border: 0;
    }

    /* ===== GALERIA ===== */
    #galeria {
      padding: 4rem 2rem;
      background: var(--cinza-claro);
    }
    #galeria .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    #galeria .grid-3 {
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
    #galeria .card {
      padding: 0;
      overflow: hidden;
      border-radius: 28px;
      background: transparent;
      box-shadow: none;
    }
    #galeria .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 28px;
      transition: 0.4s;
      border: 2px solid transparent;
    }
    #galeria .card img:hover {
      transform: scale(1.03);
      border-color: var(--dourado);
      box-shadow: 0 12px 28px rgba(1,66,100,0.15);
    }

    /* ===== WHATSAPP FLOAT ===== */
    .whatsapp-float {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background: #25d366;
      color: var(--branco);
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.2rem;
      box-shadow: 0 8px 28px rgba(37, 211, 102, 0.4);
      z-index: 999;
      text-decoration: none;
      transition: 0.3s;
      animation: pulseWhats 2s infinite;
    }
    .whatsapp-float:hover {
      transform: scale(1.08);
      box-shadow: 0 12px 40px rgba(37, 211, 102, 0.6);
    }
    @keyframes pulseWhats {
      0% { box-shadow: 0 8px 28px rgba(37, 211, 102, 0.4); }
      50% { box-shadow: 0 8px 50px rgba(37, 211, 102, 0.7); }
      100% { box-shadow: 0 8px 28px rgba(37, 211, 102, 0.4); }
    }
    .whatsapp-tooltip {
      display: none;
      position: absolute;
      right: 70px;
      background: var(--azul-profundo);
      color: var(--branco);
      padding: 0.4rem 1rem;
      border-radius: 40px;
      font-size: 0.85rem;
      white-space: nowrap;
    }
    .whatsapp-float:hover .whatsapp-tooltip {
      display: block;
    }

    /* ===== FAQ ===== */
    #faq {
      padding: 4rem 2rem;
      background: var(--branco);
    }
    #faq .container {
      max-width: 800px;
      margin: 0 auto;
    }
    details {
      background: var(--cinza-claro);
      padding: 1rem 1.5rem;
      border-radius: 16px;
      margin-bottom: 1rem;
      border: 1px solid rgba(30,75,138,0.06);
      transition: 0.3s;
    }
    details:hover {
      border-color: var(--dourado);
    }
    details summary {
      font-weight: 700;
      color: var(--azul-profundo);
      cursor: pointer;
      font-size: 1.05rem;
    }
    details p {
      margin-top: 0.8rem;
      color: #1e3a6b;
      line-height: 1.6;
    }

    /* ===== FOOTER ===== */
    footer {
      background: var(--azul-profundo);
      color: rgba(255,255,255,0.8);
      padding: 2.5rem 2rem 1.5rem;
    }
    footer .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 2rem;
      margin-bottom: 2rem;
    }
    .footer-column h4 {
      color: var(--branco);
      font-size: 1.2rem;
      margin-bottom: 1rem;
    }
    .footer-column p {
      font-size: 0.9rem;
      line-height: 1.6;
    }
    .social-icons {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
    }
    .social-icons a {
      color: rgba(255,255,255,0.7);
      font-size: 1.3rem;
      transition: 0.3s;
    }
    .social-icons a:hover {
      color: var(--dourado);
      transform: translateY(-3px);
    }
    .footer-links {
      list-style: none;
    }
    .footer-links li {
      margin-bottom: 0.5rem;
    }
    .footer-links a {
      color: rgba(255,255,255,0.7);
      text-decoration: none;
      font-size: 0.9rem;
      transition: 0.3s;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .footer-links a:hover {
      color: var(--dourado);
      padding-left: 6px;
    }
    .copyright {
      border-top: 1px solid rgba(255,255,255,0.1);
      padding-top: 1.5rem;
      text-align: center;
      font-size: 0.85rem;
      color: rgba(255,255,255,0.5);
    }
    .copyright a {
      color: var(--dourado);
      text-decoration: none;
      font-weight: 600;
    }
    .copyright a:hover {
      text-decoration: underline;
    }

    /* ===== ANIMAÇÕES GERAIS ===== */
    @keyframes fadeDown {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* ===== RESPONSIVO (ajustes finos) ===== */
    @media (max-width: 850px) {
      .nav {
        padding: 0.6rem 1.2rem;
      }
      .countdown-grid { gap: 0.8rem; }
      .countdown-item { min-width: 60px; padding: 0.3rem 0.8rem; }
      .countdown-number { font-size: 1.6rem; }
      .hero .container.grid {
        grid-template-columns: 1fr;
        gap: 2rem;
      }
      .hero-content h1 { font-size: 2.2rem; }
      .location-grid { grid-template-columns: 1fr; }
      .schedule { grid-template-columns: 1fr; }
      .speakers { grid-template-columns: 1fr 1fr; }
      .banner { height: 70vh; }
    }

    @media (max-width: 480px) {
      .hero-buttons .btn-primary, .hero-buttons .btn-ghost {
        width: 100%;
        justify-content: center;
      }
      .speakers { grid-template-columns: 1fr 1fr; }
      .brand .logo { height: 32px; }
      .brand .logo2 { height: 28px; }
      .youtube-nav-icon svg { width: 24px; height: 24px; }
      .btn-inscricao-mobile { padding: 0.4rem 1.2rem; font-size: 0.85rem; }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="nav" id="navbar">
    <div class="container wrap">
      <a class="brand" href="#top" aria-label="Início">
        <img class="logo" src="img/logo/FEUPA2026.png" alt="Logo UPA" />
        <img class="logo2" src="img/logo/logo3.png" alt="Logo FEUPA 2026" />
      </a>

     

      <!-- Botão Inscreva-se (desktop) -->
      <a class="btn-inscricao btn-inscricao-desktop" href="inscricao/index.html">
        <i class="fas fa-ticket-alt"></i> Inscreva-se
      </a>

      <!-- Menu hambúrguer (mobile) -->
      <button class="menu-toggle" id="menuToggle" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <!-- Links de navegação (inclui botão mobile) -->
      <ul class="nav-links" id="navLinks">
        <li><a href="#sobre">Sobre</a></li>
        <li><a href="#programacao">Programação</a></li>
        <li><a href="#palestrantes">Igrejas Jur.</a></li>
        <li><a href="#localizacao">Localização</a></li>
        <li><a href="#faq">Dúvidas</a></li>
        <li>
          <a class="btn-inscricao btn-inscricao-mobile" href="inscricao/index.html">
            <i class="fas fa-ticket-alt"></i> Inscreva-se
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- BANNER PRINCIPAL (com profundidade) -->
  <div class="banner" id="banner">
    <img src="img/banner/banner.jpeg" alt="FEUPA 2026" class="banner-mobile" id="bannerImg" />
    <div class="light-ray"></div>
    <div class="particles-banner">
      <div class="particle-b"></div>
      <div class="particle-b"></div>
      <div class="particle-b"></div>
      <div class="particle-b"></div>
      <div class="particle-b"></div>
      <div class="particle-b"></div>
      <div class="particle-b"></div>
    </div>
  </div>

  <!-- CONTADOR REGRESSIVO -->
  <div class="countdown-container">
    <div class="container">
      <div class="countdown-title">FALTAM APENAS:</div>
      <div class="countdown-grid" id="countdown-grid">
        <div class="countdown-item">
          <div class="countdown-number" id="days">00</div>
          <div class="countdown-label">Dias</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-number" id="hours">00</div>
          <div class="countdown-label">Horas</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-number" id="minutes">00</div>
          <div class="countdown-label">Minutos</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-number" id="seconds">00</div>
          <div class="countdown-label">Segundos</div>
        </div>
      </div>
    </div>
  </div>

  <!-- HERO -->
  <header class="hero" id="top">
    <div class="container grid">
      <div class="hero-content">
        <span class="tag">Tema 2026 • 1 Pedro 2:9-10</span>
        <h1>Congresso FEUPA "Eleitos"</h1>
        <p class="lead">Três dias de adoração, Palavra e comunhão. De <strong>31 Out – 02 Nov</strong>. <strong>Escola Master</strong>, São Mateus/ES. Descubra sua identidade em Cristo.</p>
        <div class="kpi">
          <span class="pill">Louvor</span>
          <span class="pill">Ministração da Palavra</span>
          <span class="pill">Oficinas</span>
          <span class="pill">E muito mais</span>
        </div>
        <div class="hero-buttons">
          <a href="inscricao.php" class="btn-primary"><i class="fas fa-hand-peace"></i> Garanta já sua vaga</a>
          <a href="https://wa.me/5527996365246" class="btn-ghost" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Tire dúvidas</a>
        </div>
      </div>
      <div>
        <div class="hero-card">
          <span class="tag">Destaques</span>
          <h3>Preletor</h3>
          <div>
            <div class="avatar"><img src="img/preletor.png" alt="Preletor"></div>
            <div style="font-weight:700">Rev. Esdras Emerson de Souza</div>
            <small>6º Secretário Geral do Trabalho da Adolescência</small>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- SOBRE -->
  <section id="sobre">
    <div class="container">
      <div class="section-title">
        <h2>Sobre o Congresso</h2>
        <span class="tag">Identidade • Propósito • Chamado</span>
      </div>
      <div class="grid-3">
        <div class="card">
          <h3><i class="fas fa-cross"></i> Propósito</h3>
          <p>Vamos reconhecer através da Palavra e pela ação do Espírito Santo, a verdadeira identidade que temos em Cristo, para viver de acordo com o propósito eterno do nosso Criador. Seremos fortalecidos para crescer na fé, aprender o que a Palavra diz sobre nós e servir com as boas obras que Deus já preparou.</p>
        </div>
        <div class="card">
          <h3><i class="fas fa-bible"></i> Versículo Tema</h3>
          <p>"Vós sois raça eleita, sacerdócio real, nação santa, povo de propriedade exclusiva de Deus" <em>(1 Pedro 2:9)</em>. Este versículo nos lembra que fomos escolhidos para proclamar as virtudes daquele que nos chamou das trevas para a sua maravilhosa luz.</p>
        </div>
        <div class="card">
          <h3><i class="fas fa-users"></i> Para quem é</h3>
          <p>É para todo jovem que deseja compreender sua verdadeira identidade em Cristo. Para quem não quer mais se deixar definir pelo que o mundo impõe, mas sim pela verdade da Palavra de Deus. É para aqueles que querem crescer na fé e viver o propósito que o Senhor já preparou.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- COORDENAÇÃO (carrossel) -->
  <section id="coordenacao" class="coordenacao-section">
    <div class="container">
      <div class="section-title">
        <h2>Diretoria da UPA PRNE</h2>
        <span class="tag">Organização & Liderança</span>
      </div>
      <div class="coordenacao-carousel">
        <div class="carousel-container" id="carousel-container">
          <div class="carousel-track" id="coordenacao-track">
            <!-- Itens injetados via JS -->
          </div>
          <button class="carousel-btn carousel-btn-prev" aria-label="Slide anterior"><i class="fas fa-chevron-left"></i></button>
          <button class="carousel-btn carousel-btn-next" aria-label="Próximo slide"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="carousel-indicators" id="coordenacao-indicators"></div>
      </div>
    </div>
  </section>

  <!-- PROGRAMAÇÃO (3 dias) -->
  <section id="programacao">
    <div class="container">
      <div class="section-title">
        <h2>Programação</h2>
        <span class="tag">31 Out – 02 Nov · 2026</span>
      </div>
      <div class="schedule">
        <div class="day">
          <h3>Sexta (31/10)</h3>
          <div class="slot"><div class="time">18:00</div><div><div class="title">Recepção & Credenciamento</div><div class="speaker">Chegada</div></div></div>
          <div class="slot"><div class="time">19:30</div><div><div class="title">Culto de Abertura</div><div class="speaker">Louvor & Palavra</div></div></div>
          <div class="slot"><div class="time">21:30</div><div><div class="title">Confraternização</div><div class="speaker">Integração</div></div></div>
        </div>
        <div class="day">
          <h3>Sábado (01/11)</h3>
          <div class="slot"><div class="time">08:00</div><div><div class="title">Oficina: Identidade</div><div class="speaker">Palestra</div></div></div>
          <div class="slot"><div class="time">10:00</div><div><div class="title">Culto</div><div class="speaker">Ministração</div></div></div>
          <div class="slot"><div class="time">14:00</div><div><div class="title">Oficina: Propósito</div><div class="speaker">Palestra</div></div></div>
          <div class="slot"><div class="time">16:00</div><div><div class="title">Tarde Livre</div><div class="speaker">Atividades</div></div></div>
          <div class="slot"><div class="time">19:00</div><div><div class="title">Noite Temática</div><div class="speaker">Eleitos para servir</div></div></div>
        </div>
        <div class="day">
          <h3>Domingo (02/11)</h3>
          <div class="slot"><div class="time">08:30</div><div><div class="title">Café da Manhã</div></div></div>
          <div class="slot"><div class="time">09:30</div><div><div class="title">Culto de Encerramento</div><div class="speaker">Comunhão</div></div></div>
          <div class="slot"><div class="time">12:00</div><div><div class="title">Almoço</div></div></div>
          <div class="slot"><div class="time">14:00</div><div><div class="title">Retorno</div></div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- IGREJAS JURISDICIONADAS -->
  <section id="palestrantes">
    <div class="container">
      <div class="section-title">
        <h2>Igrejas Jurisdicionadas do PRNE</h2>
      </div>
      <div class="speakers" id="igrejasContainer">
        <!-- Os cards serão gerados via JS -->
      </div>
    </div>
  </section>

  <!-- LOCALIZAÇÃO -->
  <section id="localizacao" class="location-section">
    <div class="container">
      <div class="section-title">
        <h2>Localização</h2>
        <span class="tag">Como chegar</span>
      </div>
      <div class="location-grid">
        <div class="location-card">
          <h3>ESCOLA MASTER</h3>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="info-content"><h5>Endereço</h5><p>São Mateus - ES, Brasil</p></div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-bus"></i></div>
            <div class="info-content"><h5>Transporte</h5><p>Verificar com o orientador local</p></div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-clock"></i></div>
            <div class="info-content"><h5>Horário do Evento</h5><p>31 Out – 02 Nov, 2026</p></div>
          </div>
          <div class="action-buttons">
            <a href="https://www.google.com/maps/place/S%C3%A3o+Mateus+-+ES" class="btn-map btn-primary-map" target="_blank"><i class="fas fa-map"></i> Google Maps</a>
            <a href="#" class="btn-map btn-outline-map" target="_blank"><i class="fab fa-waze"></i> Waze</a>
          </div>
        </div>
        <div class="map-responsive">
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3778.784716467168!2d-39.8338262!3d-18.718454100000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xca0da8316dda45%3A0x80f5a4621c99a163!2sSchool%20Master%20Technique!5e0!3m2!1sen!2sbr!4v1786044130859!5m2!1sen!2sbr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
      </div>
      <div class="grid-3" style="margin-top: 30px;">
        <div class="card text-center">
          <div class="info-icon" style="margin: 0 auto 15px;"><i class="fas fa-parking fa-2x"></i></div>
          <h4>Estacionamento Gratuito</h4>
          <p>Ampla área disponível para participantes</p>
        </div>
        <div class="card text-center">
          <div class="info-icon" style="margin: 0 auto 15px;"><i class="fas fa-wheelchair fa-2x"></i></div>
          <h4>Acessibilidade</h4>
          <p>Local totalmente acessível</p>
        </div>
        <div class="card text-center">
          <div class="info-icon" style="margin: 0 auto 15px;"><i class="fas fa-utensils fa-2x"></i></div>
          <h4>Alimentação</h4>
          <p>Área de alimentação disponível</p>
        </div>
      </div>
    </div>
  </section>

  <!-- GALERIA -->
  <section id="galeria">
    <div class="container">
      <div class="section-title">
        <h2>Momentos de Edições Anteriores</h2>
        <span class="tag">Galeria & testemunhos</span>
      </div>
      <div class="grid-3">
        <div class="card"><img alt="Louvor" src="img/fotos/encontro1.png"/></div>
        <div class="card"><img alt="Palavra" src="img/fotos/encontro2.png"/></div>
        <div class="card"><img alt="Comunhão" src="img/fotos/encontro3.png"/></div>
        <div class="card"><img alt="Comunhão" src="img/fotos/encontro4.png"/></div>
        <div class="card"><img alt="Comunhão" src="img/fotos/encontro5.png"/></div>
      </div>
    </div>
  </section>

  <!-- WHATSAPP FLOAT -->
  <a href="https://wa.me/5527996365246" class="whatsapp-float" target="_blank" rel="noopener">
    <i class="fab fa-whatsapp whatsapp-icon"></i>
    <div class="whatsapp-tooltip">Fale conosco!</div>
  </a>

  <!-- FAQ -->
  <section id="faq">
    <div class="container">
      <div class="section-title">
        <h2>Perguntas Frequentes</h2>
        <span class="tag">Tudo o que você precisa saber</span>
      </div>
      <details>
        <summary>Precisa pagar para participar?</summary>
        <p>Sim. O valor do primeiro lote para pessoas de 12 a 17 é de <strong>R$ 90,00</strong>. Maiores de 18 anos: <strong>R$ 120,00</strong>.</p>
      </details>
      <details>
        <summary>Terá programação?</summary>
        <p>Sim, teremos oficinas, cultos, noites temáticas e muito mais.</p>
      </details>
      <details>
        <summary>Haverá transmissão online?</summary>
        <p>Sim, os cultos noturnos serão transmitidos no canal da igreja.</p>
      </details>
    </div>
  </section>

  <!-- BANNER RODAPÉ -->
  <div class="banner" style="height: auto; min-height: 200px;">
    <img src="img/banner-footer.jpeg" alt="FEUPA 2026" style="width:100%; display:block; height:auto;" />
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h4>FEUPA 2026</h4>
          <p>Congresso "Eleitos" - Descubra quem você é em Cristo.</p>
          <div class="social-icons">
            <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/upa.prne" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
            <a href="https://wa.me/5527996365246" target="_blank"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
        <div class="footer-column">
          <h4>Links Rápidos</h4>
          <ul class="footer-links">
            <li><a href="#sobre"><i class="fas fa-arrow-right"></i> Sobre</a></li>
            <li><a href="#programacao"><i class="fas fa-arrow-right"></i> Programação</a></li>
            <li><a href="#palestrantes"><i class="fas fa-arrow-right"></i> Igrejas Juri.</a></li>
            <li><a href="inscricao.php"><i class="fas fa-arrow-right"></i> Inscrição</a></li>
            <li><a href="#localizacao"><i class="fas fa-arrow-right"></i> Localização</a></li>
          </ul>
        </div>
      </div>
      <div class="copyright">
        <p>&copy; 2026 FEUPA. Todos os direitos reservados. | Desenvolvido por <a href="https://www.instagram.com/cezar_acgomes/"><strong>XTXWK</strong></a></p>
      </div>
    </div>
  </footer>

  <!-- ÁUDIO (opcional) -->
  <audio id="musica" autoplay loop>
    <source src="img/led1.mp3" type="audio/mpeg">
    Seu navegador não suporta áudio.
  </audio>
  <script>
    // Tenta reproduzir áudio
    const audio = document.getElementById('musica');
    setTimeout(() => {
      audio.muted = false;
      audio.volume = 1.0;
      audio.play().catch(err => console.log("Autoplay bloqueado:", err));
    }, 1000);
  </script>

  <script>
    // ===== CONTADOR REGRESSIVO =====
    const targetDate = new Date("Nov 1, 2026 00:00:00").getTime();
    function updateCountdown() {
      const now = new Date().getTime();
      const distance = targetDate - now;
      if (distance <= 0) {
        document.getElementById("days").innerText = "00";
        document.getElementById("hours").innerText = "00";
        document.getElementById("minutes").innerText = "00";
        document.getElementById("seconds").innerText = "00";
        return;
      }
      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);
      document.getElementById("days").innerText = days.toString().padStart(2, "0");
      document.getElementById("hours").innerText = hours.toString().padStart(2, "0");
      document.getElementById("minutes").innerText = minutes.toString().padStart(2, "0");
      document.getElementById("seconds").innerText = seconds.toString().padStart(2, "0");
    }
    setInterval(updateCountdown, 1000);
    updateCountdown();

    // ===== NAVBAR SCROLL =====
    const nav = document.querySelector('.nav');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 40) nav.classList.add('scrolled');
      else nav.classList.remove('scrolled');
    });

    // ===== MENU MOBILE =====
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', function(e) {
      e.stopPropagation();
      navLinks.classList.toggle('open');
      this.classList.toggle('active');
    });

    // Fechar menu ao clicar em um link
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        menuToggle.classList.remove('active');
      });
    });

    // Fechar menu ao clicar fora
    document.addEventListener('click', function(e) {
      if (!nav.contains(e.target) && navLinks.classList.contains('open')) {
        navLinks.classList.remove('open');
        menuToggle.classList.remove('active');
      }
    });

    // ===== CARROSSEL COORDENAÇÃO =====
    const coordData = [
      { nome: 'Luiza Barbosa Barnabés', cargo: 'Presidente', img: 'img/luiza.jpg' },
      { nome: 'Ana Luiza Tavares de Novais Bertolini', cargo: 'Vice-Presidente', img: 'img/ana_upa.jpg' },
      { nome: 'Enos de Novais Freitas', cargo: 'Secretário Executivo', img: 'img/enos.jpg' },
      { nome: 'Kauê Vyctor Gomes Gonçalves', cargo: '1º Secretário', img: 'img/kaue2.jpeg' },
      { nome: 'Lorena Viana Nogueira', cargo: '2ª Secretária', img: 'img/lorena.jpg' },
      { nome: 'Guilherme Calebe Teixeira dos Santos', cargo: 'Tesoureiro', img: 'img/calebe7.jpeg' },
      { nome: 'Rev. Rodrigo Edelberto Souza dos Santos', cargo: 'Secretário Presbiterial de Adolescentes do PRNE', img: 'img/pastor.jpg' }
    ];

    const track = document.getElementById('coordenacao-track');
    const indicators = document.getElementById('coordenacao-indicators');
    let currentIndex = 0;
    let itemsPerView = 3;
    const totalItems = coordData.length;

    function getItemsPerView() {
      if (window.innerWidth <= 767) return 1;
      if (window.innerWidth <= 1023) return 2;
      return 3;
    }

    function renderCoordenacao() {
      track.innerHTML = '';
      coordData.forEach(item => {
        const div = document.createElement('div');
        div.className = 'carousel-item';
        div.innerHTML = `
          <div class="coordenacao-card">
            <div class="coordenacao-image"><img src="${item.img}" alt="${item.nome}"></div>
            <div class="coordenacao-info">
              <h4>${item.nome}</h4>
              <p class="coordenacao-cargo">${item.cargo}</p>
            </div>
          </div>
        `;
        track.appendChild(div);
      });
      indicators.innerHTML = '';
      const totalSlides = Math.ceil(totalItems / getItemsPerView());
      for (let i = 0; i < totalSlides; i++) {
        const btn = document.createElement('button');
        btn.className = 'indicator' + (i === 0 ? ' active' : '');
        btn.dataset.index = i;
        btn.addEventListener('click', () => goToSlide(i));
        indicators.appendChild(btn);
      }
      updateCarousel();
    }

    function updateCarousel() {
      itemsPerView = getItemsPerView();
      const totalSlides = Math.ceil(totalItems / itemsPerView);
      const itemWidth = track.parentElement.offsetWidth / itemsPerView;
      track.style.transform = `translateX(-${currentIndex * itemWidth * itemsPerView}px)`;
      document.querySelectorAll('.indicator').forEach((el, i) => {
        el.classList.toggle('active', i === currentIndex);
      });
    }

    function goToSlide(index) {
      const totalSlides = Math.ceil(totalItems / itemsPerView);
      currentIndex = Math.min(Math.max(index, 0), totalSlides - 1);
      updateCarousel();
    }

    document.querySelector('.carousel-btn-prev').addEventListener('click', () => {
      const totalSlides = Math.ceil(totalItems / itemsPerView);
      goToSlide(currentIndex - 1);
    });
    document.querySelector('.carousel-btn-next').addEventListener('click', () => {
      const totalSlides = Math.ceil(totalItems / itemsPerView);
      goToSlide(currentIndex + 1);
    });

    window.addEventListener('resize', () => {
      itemsPerView = getItemsPerView();
      const totalSlides = Math.ceil(totalItems / itemsPerView);
      if (currentIndex >= totalSlides) currentIndex = totalSlides - 1;
      updateCarousel();
    });

    renderCoordenacao();

    // ===== CARROSSEL AVATAR (dentro dos cards de igreja) =====
    document.querySelectorAll('.avatar-carousel').forEach(carousel => {
      const track = carousel.querySelector('.avatar-track');
      const slides = carousel.querySelectorAll('.avatar-slide');
      const prevBtn = carousel.querySelector('.prev-btn');
      const nextBtn = carousel.querySelector('.next-btn');
      const indicatorsContainer = carousel.parentElement.querySelector('.avatar-indicators');
      let idx = 0;
      const count = slides.length;

      if (count <= 1) return;

      indicatorsContainer.innerHTML = '';
      for (let i = 0; i < count; i++) {
        const dot = document.createElement('button');
        dot.className = 'avatar-indicator' + (i === 0 ? ' active' : '');
        dot.dataset.index = i;
        dot.addEventListener('click', () => { idx = i; updateAvatar(); });
        indicatorsContainer.appendChild(dot);
      }

      function updateAvatar() {
        track.style.transform = `translateX(-${idx * 100}%)`;
        indicatorsContainer.querySelectorAll('.avatar-indicator').forEach((el, i) => {
          el.classList.toggle('active', i === idx);
        });
      }

      prevBtn.addEventListener('click', () => { idx = (idx - 1 + count) % count; updateAvatar(); });
      nextBtn.addEventListener('click', () => { idx = (idx + 1) % count; updateAvatar(); });

      let startX = 0;
      carousel.addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
      carousel.addEventListener('touchend', e => {
        const endX = e.changedTouches[0].clientX;
        const diff = startX - endX;
        if (Math.abs(diff) > 30) {
          if (diff > 0) { idx = (idx + 1) % count; } else { idx = (idx - 1 + count) % count; }
          updateAvatar();
        }
      });
    });

    // ===== BANNER PARALLAX (movimento com mouse) =====
    const banner = document.getElementById('banner');
    const bannerImg = document.getElementById('bannerImg');

    banner.addEventListener('mousemove', (e) => {
      const rect = banner.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      const moveX = x * 20;
      const moveY = y * 15;
      bannerImg.style.transform = `scale(1.02) translate(${moveX}px, ${moveY}px)`;
    });

    banner.addEventListener('mouseleave', () => {
      bannerImg.style.transform = 'scale(1.02) translate(0, 0)';
    });
  </script>
</body>
</html>