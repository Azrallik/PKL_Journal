
@extends('layouts.dashboard')

@section('title', 'Activity Details')
@section('page-heading', 'Activity Details')

@push('styles')
<style>
    /* =========================================
       INTERACTIVE SOFT MINIMALIST JOURNAL
    ========================================= */

    .minimal-journal {
        --mj-pink: #FCEEF1;
        --mj-dusty: #E8C4CE;
        --mj-rose: #B98291;
        --mj-ink: #49383E;
        --mj-muted: #927D84;
        --mj-white: #FFFDFC;

        position: relative;
        isolation: isolate;
        min-height: 100vh;
        padding-bottom: 55px;
        color: var(--mj-ink);
    }

    /* Animated background */

    .mj-background {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
    }

    .mj-orb {
        position: absolute;
        border-radius: 50%;
        opacity: .45;
        filter: blur(3px);
        animation: mj-float 14s ease-in-out infinite alternate;
    }

    .mj-orb-one {
        width: 280px;
        height: 280px;
        top: 30px;
        right: -100px;
        background: radial-gradient(circle, #E8C4CE, transparent 70%);
    }

    .mj-orb-two {
        width: 250px;
        height: 250px;
        top: 520px;
        left: -120px;
        background: radial-gradient(circle, #F3DCE3, transparent 70%);
        animation-delay: -5s;
    }

    .mj-orb-three {
        width: 220px;
        height: 220px;
        bottom: 100px;
        right: 5%;
        background: radial-gradient(circle, #FCEEF1, transparent 70%);
        animation-delay: -8s;
    }

    .mj-floating {
        position: absolute;
        color: var(--mj-rose);
        opacity: .38;
        animation: mj-drift 8s ease-in-out infinite;
    }

    .mj-floating-one {
        top: 170px;
        left: 8%;
        font-size: 18px;
    }

    .mj-floating-two {
        top: 570px;
        right: 8%;
        font-size: 14px;
        animation-delay: -3s;
    }

    .mj-floating-three {
        bottom: 170px;
        left: 15%;
        font-size: 13px;
        animation-delay: -5s;
    }

    .mj-floating-four {
        top: 900px;
        right: 18%;
        font-size: 11px;
        animation-delay: -2s;
    }

    @keyframes mj-float {
        from {
            transform: translate(0, 0) scale(1);
        }

        to {
            transform: translate(-25px, 35px) scale(1.12);
        }
    }

    @keyframes mj-drift {
        0%, 100% {
            transform: translateY(0) rotate(0);
        }

        50% {
            transform: translateY(-17px) rotate(12deg);
        }
    }

    @keyframes mj-enter {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Main container */

    .mj-container {
        position: relative;
        z-index: 1;
        max-width: 1120px;
        margin: 0 auto;
        padding: 18px 24px;
    }

    .mj-entrance {
        animation: mj-enter .7s ease both;
    }

    /* Navigation */

    .mj-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 26px;
        color: var(--mj-muted);
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: .25s ease;
    }

    .mj-back:hover {
        color: var(--mj-rose);
        transform: translateX(-4px);
    }

    /* Hero */

    .mj-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr) 245px;
        gap: 25px;
        align-items: center;
        padding: 34px 35px;
        margin-bottom: 23px;
        overflow: hidden;
        border: 1px solid rgba(232, 196, 206, .65);
        border-radius: 23px;
        background:
            radial-gradient(circle at 90% 10%, rgba(255,255,255,.9), transparent 35%),
            linear-gradient(125deg, #FFFDFC 0%, #FCEEF1 100%);
        box-shadow: 0 10px 35px rgba(125, 83, 96, .06);
    }

    .mj-hero::after {
        content: "✦";
        position: absolute;
        right: 220px;
        bottom: -34px;
        color: rgba(185, 130, 145, .10);
        font-size: 150px;
        pointer-events: none;
    }

    .mj-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: var(--mj-rose);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .mj-eyebrow::before {
        content: "";
        width: 22px;
        height: 1px;
        background: var(--mj-rose);
    }

    .mj-title {
        margin: 0;
        color: var(--mj-ink);
        font-family: Georgia, serif;
        font-size: clamp(28px, 4vw, 43px);
        font-weight: 600;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .mj-subtitle {
        max-width: 560px;
        margin: 12px 0 0;
        color: var(--mj-muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .mj-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 22px;
    }

    .mj-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 9px 15px;
        border: 1px solid #EBD6DC;
        border-radius: 11px;
        background: rgba(255,255,255,.8);
        color: var(--mj-rose);
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: .25s ease;
    }

    .mj-button:hover {
        transform: translateY(-3px);
        border-color: var(--mj-rose);
        background: white;
        box-shadow: 0 6px 15px rgba(185, 130, 145, .12);
    }

    .mj-button-primary {
        background: var(--mj-rose);
        border-color: var(--mj-rose);
        color: white;
    }

    .mj-button-primary:hover {
        background: #A76F80;
        color: white;
    }

    /* Hero summary */

    .mj-hero-summary {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .mj-summary-box {
        min-height: 95px;
        padding: 16px 14px;
        border: 1px solid rgba(232, 196, 206, .65);
        border-radius: 16px;
        background: rgba(255, 253, 252, .75);
        transition: .25s ease;
    }

    .mj-summary-box:hover {
        transform: translateY(-4px);
        background: white;
        box-shadow: 0 8px 20px rgba(125, 83, 96, .07);
    }

    .mj-summary-icon {
        display: block;
        margin-bottom: 10px;
        color: var(--mj-rose);
        font-size: 17px;
    }

    .mj-summary-number {
        display: block;
        color: var(--mj-ink);
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 700;
    }

    .mj-summary-label {
        display: block;
        margin-top: 3px;
        color: var(--mj-muted);
        font-size: 9px;
    }

    /* General cards */

    .mj-card {
        border: 1px solid rgba(232, 196, 206, .55);
        border-radius: 20px;
        background: rgba(255, 253, 252, .90);
        box-shadow: 0 8px 30px rgba(125, 83, 96, .05);
        backdrop-filter: blur(12px);
    }

    .mj-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 20px;
    }

    .mj-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--mj-pink);
        color: var(--mj-rose);
        font-size: 17px;
    }

    .mj-section-heading h2 {
        margin: 0;
        color: var(--mj-ink);
        font-size: 15px;
        font-weight: 750;
    }

    .mj-section-heading p {
        margin: 3px 0 0;
        color: var(--mj-muted);
        font-size: 11px;
    }

    /* =========================================
       FIXED CONTENT LAYOUT
       Gallery is outside the two-column grid.
    ========================================= */

    .mj-main-content {
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 100%;
    }

    .mj-content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(230px, .8fr);
        gap: 20px;
        align-items: stretch;
        width: 100%;
    }

    /* Activity description */

    .mj-story {
        height: 100%;
        padding: 27px 29px;
        animation-delay: .08s;
    }

    .mj-description {
        color: #74636A;
        font-size: 13px;
        line-height: 1.95;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .mj-description.is-collapsed {
        max-height: 155px;
        overflow: hidden;
        position: relative;
    }

    .mj-description.is-collapsed::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 45px;
        background: linear-gradient(transparent, #FFFDFC);
    }

    .mj-expand-button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--mj-rose);
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
    }

    .mj-expand-button:hover {
        color: #8E596B;
    }

    /* Side information */

    .mj-side {
        display: flex;
        flex-direction: column;
        gap: 15px;
        height: 100%;
    }

    .mj-info-card {
        flex: 1;
        padding: 21px;
        animation-delay: .14s;
    }

    .mj-info-title {
        margin: 0 0 17px;
        color: var(--mj-ink);
        font-size: 13px;
        font-weight: 750;
    }

    .mj-info-row {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 12px 0;
        border-bottom: 1px solid #F4E9EC;
    }

    .mj-info-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .mj-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #FAF0F3;
        color: var(--mj-rose);
    }

    .mj-info-label {
        display: block;
        margin-bottom: 4px;
        color: #A8959C;
        font-size: 9px;
    }

    .mj-info-value {
        display: block;
        color: var(--mj-ink);
        font-size: 11px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* Quote */

    .mj-quote {
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
        padding: 23px 21px;
        border: 1px solid #EBD8DE;
        border-radius: 18px;
        background: linear-gradient(140deg, #FCEEF1, #FFFDFC);
        animation-delay: .2s;
    }

    .mj-quote-mark {
        display: block;
        margin-bottom: 8px;
        color: var(--mj-rose);
        font-family: Georgia, serif;
        font-size: 34px;
        line-height: .8;
    }

    .mj-quote p {
        margin: 0;
        color: #806B73;
        font-family: Georgia, serif;
        font-size: 13px;
        font-style: italic;
        line-height: 1.8;
    }

    .mj-quote-decoration {
        position: absolute;
        right: 13px;
        bottom: 0;
        color: rgba(185, 130, 145, .15);
        font-size: 65px;
    }

    /* =========================================
       FULL WIDTH GALLERY
    ========================================= */

    .mj-gallery-card {
        width: 100%;
        padding: 27px 29px;
        margin-top: 0;
        animation-delay: .2s;
    }

    .mj-gallery-count {
        margin-left: auto;
        padding: 6px 11px;
        border-radius: 30px;
        background: var(--mj-pink);
        color: var(--mj-rose);
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .mj-gallery {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .mj-photo {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        border: 0;
        border-radius: 14px;
        background: #F8EDF0;
        cursor: zoom-in;
        padding: 0;
        text-align: left;
    }

    .mj-photo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease, filter .3s ease;
    }

    .mj-photo::after {
        content: "⌕";
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(73, 56, 62, .25);
        color: white;
        font-size: 30px;
        opacity: 0;
        transition: .3s ease;
    }

    .mj-photo:hover img {
        transform: scale(1.08);
    }

    .mj-photo:hover::after {
        opacity: 1;
    }

    .mj-empty-gallery {
        padding: 38px 20px;
        border: 1px dashed #E8C4CE;
        border-radius: 15px;
        background: #FFFAFB;
        text-align: center;
    }

    .mj-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin-bottom: 12px;
        border-radius: 15px;
        background: var(--mj-pink);
        color: var(--mj-rose);
        font-size: 22px;
    }

    .mj-empty-gallery p {
        margin: 0;
        color: var(--mj-muted);
        font-size: 12px;
    }

    /* =========================================
       PHOTO LIGHTBOX
       Preview area starts BELOW the navbar.
       The navbar will not be covered or overlap
       the top edge of the image frame.
    ========================================= */

    .mj-lightbox {
        --mj-navbar-safe-space: 100px;

        position: fixed;
        top: var(--mj-navbar-safe-space);
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 9999;

        display: flex;
        align-items: center;
        justify-content: center;

        box-sizing: border-box;
        overflow-y: auto;
        overflow-x: hidden;

        padding: 22px 75px 30px;

        background: rgba(43, 31, 36, .90);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);

        opacity: 0;
        visibility: hidden;
        pointer-events: none;

        transition:
            opacity .25s ease,
            visibility .25s ease;
    }

    .mj-lightbox.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .mj-lightbox-inner {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        width: min(900px, 100%);
        max-width: 100%;
        max-height: calc(100dvh - var(--mj-navbar-safe-space) - 55px);

        margin: auto;
        padding: 0;

        text-align: center;

        transform: scale(.96);
        transition: transform .25s ease;
    }

    .mj-lightbox.is-open .mj-lightbox-inner {
        transform: scale(1);
    }

    .mj-lightbox-image {
        display: block;

        width: auto;
        height: auto;
        max-width: 100%;
        max-height: calc(100dvh - var(--mj-navbar-safe-space) - 145px);

        margin: auto;

        border: 5px solid rgba(255,255,255,.9);
        border-radius: 13px;

        object-fit: contain;

        box-shadow: 0 20px 60px rgba(0,0,0,.25);
    }

    .mj-lightbox-caption {
        flex-shrink: 0;
        margin-top: 14px;
        color: white;
        font-size: 11px;
    }

    .mj-lightbox-close,
    .mj-lightbox-nav {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;

        border: 1px solid rgba(255,255,255,.25);
        border-radius: 50%;

        background: rgba(255,255,255,.13);
        color: white;

        cursor: pointer;
        transition: .2s ease;
    }

    .mj-lightbox-close:hover,
    .mj-lightbox-nav:hover {
        background: rgba(255,255,255,.28);
        transform: scale(1.07);
    }

    /* Close button stays inside the lightbox area */

    .mj-lightbox-close {
        position: fixed;
        top: calc(var(--mj-navbar-safe-space) + 14px);
        right: 25px;
        z-index: 10001;

        width: 40px;
        height: 40px;

        font-size: 22px;
    }

    /* Previous / next buttons */

    .mj-lightbox-nav {
        top: 50%;
        z-index: 10001;

        width: 42px;
        height: 42px;

        font-size: 20px;
        transform: translateY(-50%);
    }

    .mj-lightbox-nav:hover {
        transform: translateY(-50%) scale(1.07);
    }

    .mj-lightbox-prev {
        left: 18px;
    }

    .mj-lightbox-next {
        right: 18px;
    }

    /* Toast */

    .mj-toast {
        position: fixed;
        z-index: 10000;
        right: 25px;
        bottom: 25px;

        display: flex;
        align-items: center;
        gap: 9px;

        padding: 12px 17px;
        border: 1px solid #EBD6DC;
        border-radius: 13px;

        background: #FFFDFC;
        color: var(--mj-ink);

        font-size: 11px;
        font-weight: 700;

        box-shadow: 0 10px 30px rgba(73, 56, 62, .12);

        opacity: 0;
        visibility: hidden;
        transform: translateY(12px);
        transition: .25s ease;
    }

    .mj-toast.is-visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .mj-toast span {
        color: var(--mj-rose);
    }

    /* Closing note */

    .mj-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 25px 10px 5px;
        color: #A18B93;
        font-family: Georgia, serif;
        font-size: 12px;
        font-style: italic;
    }

    .mj-note span {
        color: var(--mj-rose);
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 850px) {

        .mj-hero {
            grid-template-columns: 1fr;
        }

        .mj-hero-summary {
            max-width: 350px;
        }

        .mj-content-grid {
            grid-template-columns: 1fr;
        }

        .mj-side {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: auto;
        }

        .mj-info-card {
            height: 100%;
        }

        .mj-gallery {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .mj-lightbox {
            --mj-navbar-safe-space: 90px;
            padding-right: 58px;
            padding-left: 58px;
        }

        .mj-lightbox-prev {
            left: 8px;
        }

        .mj-lightbox-next {
            right: 8px;
        }

        .mj-lightbox-close {
            right: 15px;
        }
    }

    @media (max-width: 600px) {

        .mj-container {
            padding: 12px 15px;
        }

        .mj-hero {
            padding: 25px 21px;
            border-radius: 19px;
        }

        .mj-title {
            font-size: 30px;
        }

        .mj-side {
            grid-template-columns: 1fr;
        }

        .mj-story,
        .mj-gallery-card {
            padding: 21px 19px;
        }

        .mj-gallery {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .mj-photo {
            border-radius: 11px;
        }

        .mj-lightbox {
            --mj-navbar-safe-space: 80px;

            align-items: center;

            padding: 25px 15px 90px;
        }

        .mj-lightbox-inner {
            max-height: calc(100dvh - var(--mj-navbar-safe-space) - 125px);
        }

        .mj-lightbox-image {
            max-width: 100%;
            max-height: calc(100dvh - var(--mj-navbar-safe-space) - 205px);
        }

        .mj-lightbox-caption {
            margin-top: 10px;
        }

        .mj-lightbox-nav {
            top: auto;
            bottom: -68px;
            transform: none;
        }

        .mj-lightbox-nav:hover {
            transform: scale(1.07);
        }

        .mj-lightbox-prev {
            left: calc(50% - 50px);
        }

        .mj-lightbox-next {
            right: calc(50% - 50px);
        }

        .mj-lightbox-close {
            top: calc(var(--mj-navbar-safe-space) + 8px);
            right: 15px;
            width: 38px;
            height: 38px;
        }
    }

    @media (max-width: 380px) {

        .mj-lightbox {
            padding-right: 10px;
            padding-left: 10px;
        }

        .mj-lightbox-image {
            border-width: 4px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .minimal-journal *,
        .minimal-journal *::before,
        .minimal-journal *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endpush

@section('content')
<div class="minimal-journal">

    {{-- Animated background --}}
    <div class="mj-background" aria-hidden="true">
        <div class="mj-orb mj-orb-one"></div>
        <div class="mj-orb mj-orb-two"></div>
        <div class="mj-orb mj-orb-three"></div>

        <span class="mj-floating mj-floating-one">✦</span>
        <span class="mj-floating mj-floating-two">✧</span>
        <span class="mj-floating mj-floating-three">♡</span>
        <span class="mj-floating mj-floating-four">✦</span>
    </div>

    <div class="mj-container">

        {{-- Back navigation --}}
        <a href="{{ url('/activities') }}" class="mj-back mj-entrance">
            <span>←</span>
            Back to activities
        </a>

        {{-- Hero section --}}
        <header class="mj-hero mj-entrance">

            <div>
                <div class="mj-eyebrow">My Internship Journal</div>

                <h1 class="mj-title">{{ $activity->title }}</h1>

                <p class="mj-subtitle">
                    A little collection of moments, experiences, and things
                    learned along the way. Every day is another page of your journey.
                </p>

                <div class="mj-hero-actions">

                    <button
                        type="button"
                        class="mj-button"
                        id="copyTitleButton"
                    >
                        <span>⧉</span>
                        Copy title
                    </button>

                    <a
                        href="#activity-gallery"
                        class="mj-button mj-button-primary"
                    >
                        <span>♡</span>
                        Explore photos
                    </a>

                </div>
            </div>

            <div class="mj-hero-summary">

                <div class="mj-summary-box">
                    <span class="mj-summary-icon">♡</span>

                    <span class="mj-summary-number">
                        {{ $activity->photos->count() }}
                    </span>

                    <span class="mj-summary-label">
                        Captured moments
                    </span>
                </div>

                <div class="mj-summary-box">
                    <span class="mj-summary-icon">✦</span>

                    <span class="mj-summary-number">01</span>

                    <span class="mj-summary-label">
                        Journal entry
                    </span>
                </div>

            </div>

        </header>

        {{-- Main content wrapper --}}
        <main class="mj-main-content">

            {{-- Description and side information --}}
            <div class="mj-content-grid">

                {{-- Activity description --}}
                <section class="mj-card mj-story mj-entrance">

                    <div class="mj-section-heading">

                        <div class="mj-section-icon">✎</div>

                        <div>
                            <h2>Activity Overview</h2>
                            <p>Details of this journal entry</p>
                        </div>

                    </div>

                    <div
                        class="mj-description"
                        id="activityDescription"
                    >
                        @if($activity->description)
                            {{ $activity->description }}
                        @else
                            <span style="color:#B9A9AE;font-style:italic;">
                                No description has been added to this activity yet.
                            </span>
                        @endif
                    </div>

                    <button
                        type="button"
                        class="mj-expand-button"
                        id="descriptionToggle"
                        hidden
                    >
                        Read more ↓
                    </button>

                </section>

                {{-- Side information --}}
                <aside class="mj-side">

                    <section class="mj-card mj-info-card mj-entrance">

                        <h3 class="mj-info-title">
                            Entry Information
                        </h3>

                        <div class="mj-info-row">

                            <div class="mj-info-icon">♡</div>

                            <div>
                                <span class="mj-info-label">
                                    Activity Date
                                </span>

                                <span class="mj-info-value">
                                    {{ $activity->activity_date
                                        ? \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d F Y')
                                        : 'Date not available' }}
                                </span>
                            </div>

                        </div>

                        <div class="mj-info-row">

                            <div class="mj-info-icon">◷</div>

                            <div>
                                <span class="mj-info-label">
                                    Created On
                                </span>

                                <span class="mj-info-value">
                                    {{ $activity->created_at
                                        ? $activity->created_at->translatedFormat('d F Y')
                                        : 'Not available' }}
                                </span>
                            </div>

                        </div>

                        <div class="mj-info-row">

                            <div class="mj-info-icon">▧</div>

                            <div>
                                <span class="mj-info-label">
                                    Photo Collection
                                </span>

                                <span class="mj-info-value">
                                    {{ $activity->photos->count() }} uploaded
                                </span>
                            </div>

                        </div>

                    </section>

                    {{-- Quote card --}}
                    <section class="mj-quote mj-entrance">

                        <span class="mj-quote-mark">“</span>

                        <p>
                            Small steps every day lead to beautiful
                            things worth remembering.
                        </p>

                        <span class="mj-quote-decoration">✧</span>

                    </section>

                </aside>

            </div>

            {{-- Full width gallery --}}
            <section
                class="mj-card mj-gallery-card mj-entrance"
                id="activity-gallery"
            >

                <div class="mj-section-heading">

                    <div class="mj-section-icon">♡</div>

                    <div>
                        <h2>Activity Gallery</h2>
                        <p>Captured moments from this activity</p>
                    </div>

                    <span class="mj-gallery-count">
                        {{ $activity->photos->count() }}
                        {{ $activity->photos->count() === 1 ? 'Photo' : 'Photos' }}
                    </span>

                </div>

                @if($activity->photos->count() > 0)

                    <div
                        class="mj-gallery"
                        id="activityPhotoGallery"
                    >

                        @foreach($activity->photos as $index => $photo)

                            <button
                                type="button"
                                class="mj-photo"
                                data-photo-index="{{ $index }}"
                                aria-label="Open activity photo {{ $index + 1 }}"
                            >
                                <img
                                    src="{{ asset('storage/' . $photo->image_path) }}"
                                    alt="Activity photo {{ $index + 1 }}"
                                    loading="lazy"
                                >
                            </button>

                        @endforeach

                    </div>

                @else

                    <div class="mj-empty-gallery">

                        <div class="mj-empty-icon">♡</div>

                        <p>
                            No photos have been added to this activity yet.
                        </p>

                    </div>

                @endif

            </section>

        </main>

        {{-- Closing note --}}
        <div class="mj-note mj-entrance">
            <span>✦</span>
            Every little experience is part of your journey.
            <span>✦</span>
        </div>

    </div>

    {{-- Interactive photo lightbox --}}
    <div
        class="mj-lightbox"
        id="photoLightbox"
        role="dialog"
        aria-modal="true"
        aria-label="Activity photo viewer"
        aria-hidden="true"
    >

        <div class="mj-lightbox-inner">

            <button
                type="button"
                class="mj-lightbox-close"
                id="lightboxClose"
                aria-label="Close photo viewer"
            >
                ×
            </button>

            <button
                type="button"
                class="mj-lightbox-nav mj-lightbox-prev"
                id="lightboxPrev"
                aria-label="Previous photo"
            >
                ‹
            </button>

            <img
                src=""
                alt="Activity photo preview"
                class="mj-lightbox-image"
                id="lightboxImage"
            >

            <div
                class="mj-lightbox-caption"
                id="lightboxCaption"
            ></div>

            <button
                type="button"
                class="mj-lightbox-nav mj-lightbox-next"
                id="lightboxNext"
                aria-label="Next photo"
            >
                ›
            </button>

        </div>

    </div>

    {{-- Copy notification --}}
    <div
        class="mj-toast"
        id="copyToast"
        role="status"
        aria-live="polite"
    >
        <span>♡</span>
        Title copied successfully!
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       COPY ACTIVITY TITLE
    ===================================== */

    const copyButton = document.getElementById('copyTitleButton');
    const toast = document.getElementById('copyToast');
    const activityTitle = @json($activity->title);

    let toastTimeout;

    function showToast(message) {
        if (!toast) return;

        toast.innerHTML = '<span>♡</span> ' + message;
        toast.classList.add('is-visible');

        clearTimeout(toastTimeout);

        toastTimeout = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 2300);
    }

    if (copyButton) {

        copyButton.addEventListener('click', async function () {

            try {

                if (navigator.clipboard && window.isSecureContext) {

                    await navigator.clipboard.writeText(activityTitle);

                } else {

                    const temporaryInput = document.createElement('textarea');

                    temporaryInput.value = activityTitle;
                    temporaryInput.style.position = 'fixed';
                    temporaryInput.style.opacity = '0';

                    document.body.appendChild(temporaryInput);
                    temporaryInput.select();

                    const copied = document.execCommand('copy');

                    temporaryInput.remove();

                    if (!copied) {
                        throw new Error('Copy command failed');
                    }
                }

                showToast('Title copied successfully!');

            } catch (error) {

                showToast('Unable to copy title.');

            }

        });

    }

    /* =====================================
       DESCRIPTION SHOW MORE / LESS
    ===================================== */

    const description = document.getElementById('activityDescription');
    const descriptionToggle = document.getElementById('descriptionToggle');

    if (description && descriptionToggle) {

        requestAnimationFrame(function () {

            if (description.scrollHeight > 165) {

                description.classList.add('is-collapsed');
                descriptionToggle.hidden = false;

            }

        });

        descriptionToggle.addEventListener('click', function () {

            const isCollapsed = description.classList.toggle('is-collapsed');

            descriptionToggle.textContent = isCollapsed
                ? 'Read more ↓'
                : 'Read less ↑';

        });

    }

    /* =====================================
       PHOTO LIGHTBOX
    ===================================== */

    const gallery = document.getElementById('activityPhotoGallery');
    const lightbox = document.getElementById('photoLightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxCaption = document.getElementById('lightboxCaption');

    const closeButton = document.getElementById('lightboxClose');
    const previousButton = document.getElementById('lightboxPrev');
    const nextButton = document.getElementById('lightboxNext');

    if (!gallery || !lightbox || !lightboxImage) return;

    const photoButtons = Array.from(
        gallery.querySelectorAll('.mj-photo')
    );

    const photoSources = photoButtons.map(function (button) {

        const image = button.querySelector('img');

        return {
            src: image.src,
            alt: image.alt
        };

    });

    let currentPhoto = 0;
    let previousFocus = null;

    function displayPhoto(index) {

        if (!photoSources.length) return;

        currentPhoto = (index + photoSources.length) % photoSources.length;

        const photo = photoSources[currentPhoto];

        lightboxImage.src = photo.src;
        lightboxImage.alt = photo.alt;

        lightboxCaption.textContent =
            'Photo ' + (currentPhoto + 1) + ' of ' + photoSources.length;

    }

    function openLightbox(index) {

        previousFocus = document.activeElement;

        displayPhoto(index);

        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        closeButton.focus();

    }

    function closeLightbox() {

        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

        lightboxImage.src = '';

        if (previousFocus) {
            previousFocus.focus();
        }

    }

    photoButtons.forEach(function (button, index) {

        button.addEventListener('click', function () {

            openLightbox(index);

        });

    });

    closeButton.addEventListener('click', closeLightbox);

    previousButton.addEventListener('click', function () {

        displayPhoto(currentPhoto - 1);

    });

    nextButton.addEventListener('click', function () {

        displayPhoto(currentPhoto + 1);

    });

    lightbox.addEventListener('click', function (event) {

        if (event.target === lightbox) {
            closeLightbox();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (!lightbox.classList.contains('is-open')) return;

        if (event.key === 'Escape') {
            closeLightbox();
        }

        if (event.key === 'ArrowLeft') {
            displayPhoto(currentPhoto - 1);
        }

        if (event.key === 'ArrowRight') {
            displayPhoto(currentPhoto + 1);
        }

    });

});
</script>
@endpush