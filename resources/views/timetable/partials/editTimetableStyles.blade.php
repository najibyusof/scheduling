<style type="text/css">
    .te-page {
        --te-primary: #3a57e8;
        --te-primary-dark: #2d46c9;
        --te-ink: #1c2740;
        --te-muted: #667085;
        --te-line: #e4e9f2;
        --te-soft: #f5f7fc;
        --te-green: #12b76a;
        --te-amber: #f79009;
        --te-red: #f04438;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .te-page .te-hidden {
        display: none !important;
    }

    /* Overview */
    .te-page .te-overview {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.9fr);
        gap: 22px;
        overflow: hidden;
        padding: 24px;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(135deg, #0e1633 0%, #1e2f73 45%, #3a57e8 100%);
        box-shadow: 0 18px 40px rgba(24, 42, 120, 0.22);
    }

    .te-page .te-overview::before,
    .te-page .te-overview::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .te-page .te-overview::before {
        width: 280px;
        height: 280px;
        top: -130px;
        right: -70px;
        background: radial-gradient(circle, rgba(124, 155, 255, 0.45), rgba(124, 155, 255, 0));
    }

    .te-page .te-overview::after {
        width: 220px;
        height: 220px;
        bottom: -120px;
        left: 32%;
        background: radial-gradient(circle, rgba(142, 240, 208, 0.22), rgba(142, 240, 208, 0));
    }

    .te-page .te-overview > * {
        position: relative;
        z-index: 1;
    }

    .te-page .te-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .te-page .te-overview h2 {
        margin: 12px 0 6px;
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.25;
    }

    .te-page .te-overview-copy > p {
        max-width: 620px;
        margin: 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .te-page .te-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }

    .te-page .te-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.92);
        font-size: 11px;
        font-weight: 600;
    }

    .te-page .te-overview-side {
        padding: 16px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
    }

    .te-page .te-status-line {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .te-page .te-status-pill,
    .te-page .te-lock-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .te-page .te-status-pill {
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
    }

    .te-page .te-status-pill i {
        font-size: 7px;
        color: #fdb022;
    }

    .te-page .te-status-pill.is-live i {
        color: #6ce9a6;
    }

    .te-page .te-lock-pill {
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.85);
    }

    .te-page .te-progress-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 10px;
    }

    .te-page .te-progress-head strong {
        display: block;
        margin-top: 2px;
        font-size: 24px;
        line-height: 1;
    }

    .te-page .te-progress-label,
    .te-page .te-progress-head > span {
        color: rgba(255, 255, 255, 0.7);
        font-size: 10.5px;
        font-weight: 600;
    }

    .te-page .te-progress-track {
        height: 8px;
        margin: 10px 0 14px;
        overflow: hidden;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
    }

    .te-page .te-progress-fill {
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #7c9bff, #8ef0d0);
        transition: width 0.6s ease;
    }

    .te-page .te-stat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .te-page .te-stat {
        padding: 9px 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
    }

    .te-page .te-stat span {
        display: block;
        color: rgba(255, 255, 255, 0.68);
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .te-page .te-stat strong {
        display: block;
        margin-top: 2px;
        font-size: 18px;
        line-height: 1.1;
    }

    .te-page .te-stat small {
        color: rgba(255, 255, 255, 0.65);
        font-size: 11px;
        font-weight: 600;
    }

    .te-page .te-lock-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 11px 14px;
        border: 1px solid #f7d58b;
        border-radius: 12px;
        background: #fff8e8;
        color: #7a4b00;
        font-size: 11.5px;
        line-height: 1.5;
    }

    .te-page .te-lock-note i {
        margin-top: 2px;
        color: #dc6803;
    }

    /* Section navigation */
    .te-page .te-subnav {
        position: sticky;
        top: 58px;
        z-index: 20;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px;
        border: 1px solid rgba(220, 228, 242, 0.95);
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 8px 22px rgba(23, 32, 51, 0.07);
        backdrop-filter: blur(14px);
    }

    .te-page .te-subnav-links {
        display: flex;
        gap: 4px;
        overflow-x: auto;
        max-width: 100%;
    }

    .te-page .te-subnav-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 10px;
        color: #475467;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.2s, color 0.2s;
    }

    .te-page .te-subnav-link:hover {
        background: #f4f6fb;
        color: var(--te-primary-dark);
        text-decoration: none;
    }

    .te-page .te-subnav-link.active {
        background: #eef2ff;
        color: var(--te-primary-dark);
    }

    .te-page .te-subnav-meta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 8px;
        color: var(--te-muted);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Cards and section headers */
    body.premium-ui.hope-ui .te-page .box.hope-preset-card {
        margin: 0;
        border: 1px solid var(--te-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(23, 32, 51, 0.05);
        overflow: hidden;
    }

    body.premium-ui.hope-ui .te-page .box.hope-preset-card > .box-header::after {
        display: none;
    }

    body.premium-ui.hope-ui .te-page .hope-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 22px;
        border-bottom: 1px solid #eef1f6;
        background: linear-gradient(180deg, #fff, #fbfcff);
    }

    body.premium-ui.hope-ui .te-page .hope-preset-body {
        padding: 20px 22px 24px;
    }

    .te-page .te-section-head {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .te-page .te-section-head-inline {
        padding-bottom: 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid #eef1f6;
    }

    .te-page .te-section-icon {
        display: grid;
        place-items: center;
        flex: 0 0 auto;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #eef2ff, #e2e9ff);
        color: var(--te-primary);
        font-size: 16px;
    }

    .te-page .te-section-title {
        margin: 0;
        color: var(--te-ink);
        font-size: 15px;
        font-weight: 700;
        line-height: 1.3;
    }

    .te-page .te-section-subtitle {
        margin: 3px 0 0;
        color: var(--te-muted);
        font-size: 11.5px;
        line-height: 1.45;
    }

    /* Form controls */
    body.premium-ui.hope-ui .te-page .form-group {
        margin-bottom: 16px;
    }

    body.premium-ui.hope-ui .te-page .form-group > label {
        display: block;
        margin-bottom: 6px;
        color: #475467;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    body.premium-ui.hope-ui .te-page .form-control {
        height: 44px;
        padding: 9px 12px;
        border: 1px solid #d7deea;
        border-radius: 11px;
        background: #fff;
        color: var(--te-ink);
        font-size: 12.5px;
        box-shadow: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    body.premium-ui.hope-ui .te-page textarea.form-control {
        min-height: 112px;
        line-height: 1.55;
        resize: vertical;
    }

    body.premium-ui.hope-ui .te-page .form-control:focus {
        border-color: var(--te-primary);
        outline: 0;
        box-shadow: 0 0 0 3px rgba(58, 87, 232, 0.14);
    }

    body.premium-ui.hope-ui .te-page .form-control[disabled],
    body.premium-ui.hope-ui .te-page .form-control[readonly] {
        background: #f4f6fb;
        color: #667085;
    }

    .te-page .te-field-hint {
        display: block;
        margin-top: 5px;
        color: #98a2b3;
        font-size: 10.5px;
        line-height: 1.4;
    }

    /* Criteria toggles */
    .te-page .te-criteria-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    body.premium-ui.hope-ui .te-page label.te-toggle-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0;
        padding: 14px;
        border: 1px solid var(--te-line);
        border-radius: 14px;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
    }

    body.premium-ui.hope-ui .te-page label.te-toggle-card:hover {
        border-color: #c9d5ff;
        box-shadow: 0 8px 20px rgba(58, 87, 232, 0.08);
        transform: translateY(-1px);
    }

    .te-page .te-toggle-card input {
        position: absolute;
        width: 0;
        height: 0;
        opacity: 0;
        pointer-events: none;
    }

    .te-page .te-switch {
        position: relative;
        flex: 0 0 auto;
        width: 40px;
        height: 22px;
        margin-top: 1px;
        border-radius: 999px;
        background: #d0d7e6;
        transition: background 0.2s;
    }

    .te-page .te-switch::after {
        content: "";
        position: absolute;
        top: 3px;
        left: 3px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.25);
        transition: transform 0.2s;
    }

    .te-page input:checked + .te-switch {
        background: linear-gradient(135deg, #3a57e8, #6d5dfc);
    }

    .te-page input:checked + .te-switch::after {
        transform: translateX(18px);
    }

    .te-page input:disabled + .te-switch {
        opacity: 0.55;
    }

    .te-page .te-toggle-copy strong {
        display: block;
        color: var(--te-ink);
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1.35;
    }

    .te-page .te-toggle-copy small {
        display: block;
        margin-top: 3px;
        color: var(--te-muted);
        font-size: 11px;
        font-weight: 500;
        line-height: 1.45;
    }

    .te-page input:checked ~ .te-toggle-copy strong {
        color: var(--te-primary-dark);
    }

    /* Space picker */
    .te-page .te-space-toolbar,
    .te-page .te-course-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    .te-page .te-search-box {
        position: relative;
        flex: 1 1 220px;
        min-width: 180px;
    }

    .te-page .te-search-box > i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #98a2b3;
        font-size: 12px;
        pointer-events: none;
    }

    .te-page .te-search-box input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 32px;
        border: 1px solid #d7deea;
        border-radius: 10px;
        background: #fff;
        color: var(--te-ink);
        font-size: 12px;
        outline: 0;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .te-page .te-search-box input:focus {
        border-color: var(--te-primary);
        box-shadow: 0 0 0 3px rgba(58, 87, 232, 0.12);
    }

    .te-page .te-chip-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 34px;
        padding: 0 11px;
        border: 1px solid var(--te-line);
        border-radius: 999px;
        background: #fff;
        color: #475467;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
    }

    .te-page .te-chip-btn:hover {
        border-color: #c9d5ff;
        background: #f4f7ff;
        color: var(--te-primary-dark);
    }

    .te-page .te-space-counts {
        color: var(--te-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .te-page .te-space-counts strong {
        color: var(--te-primary-dark);
    }

    .te-page .te-space-tree {
        max-height: 360px;
        overflow: auto;
        padding: 10px 12px;
        border: 1px solid var(--te-line);
        border-radius: 14px;
        background: #fbfcff;
    }

    .te-page .te-space-tree ul {
        margin: 0;
        padding-left: 16px;
        list-style: none;
    }

    .te-page .te-space-tree > ul#tree1 {
        padding-left: 0;
    }

    .te-page .te-space-tree li {
        padding: 2px 0;
    }

    .te-page .te-space-tree li > ul {
        margin-left: 8px;
        padding-left: 14px;
        border-left: 1px dashed #d9e1ef;
    }

    .te-page .te-space-tree li > a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 6px;
        border-radius: 7px;
        color: #344054;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .te-page .te-space-tree li > a:hover {
        background: #eef2ff;
        color: var(--te-primary-dark);
        text-decoration: none;
    }

    .te-page .te-space-tree li li > a {
        color: #475467;
        font-size: 11.5px;
        font-weight: 600;
    }

    .te-page .te-space-tree li li li > a {
        color: #667085;
        font-weight: 500;
    }

    .te-page .te-space-tree button {
        height: 24px;
        margin: 0 4px 0 2px;
        padding: 0 8px;
        border: 1px solid #d5deff;
        border-radius: 999px;
        background: #eef2ff;
        color: var(--te-primary-dark);
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .te-page .te-space-tree button:hover {
        background: #dfe7ff;
    }

    .te-page .te-space-tree input[name="lstSpace"] {
        width: 15px;
        height: 15px;
        margin-right: 6px !important;
        accent-color: var(--te-primary);
        vertical-align: middle;
    }

    body.premium-ui.hope-ui .te-page .te-space-tree li label {
        display: inline-flex;
        align-items: center;
        margin: 0;
        padding: 2px 0;
        color: #475467;
        font-size: 11.5px;
        font-weight: 500;
        cursor: pointer;
    }

    .te-page .te-space-hidden {
        display: none !important;
    }

    /* Constraint toolbar */
    .te-page .te-constraints-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .te-page .te-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    body.premium-ui.hope-ui .te-page label.te-inline-switch {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding: 7px 11px;
        border: 1px solid var(--te-line);
        border-radius: 999px;
        background: #fbfcff;
        color: #475467;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .te-page .te-inline-switch input {
        position: absolute;
        width: 0;
        height: 0;
        opacity: 0;
        pointer-events: none;
    }

    .te-page .te-switch.sm {
        width: 32px;
        height: 18px;
        margin: 0;
    }

    .te-page .te-switch.sm::after {
        top: 2px;
        left: 2px;
        width: 14px;
        height: 14px;
    }

    .te-page input:checked + .te-switch.sm::after {
        transform: translateX(14px);
    }

    .te-page .te-filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .te-page .te-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 34px;
        padding: 0 10px;
        border: 1px solid var(--te-line);
        border-radius: 999px;
        background: #fff;
        color: #475467;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
    }

    .te-page .te-filter-btn:hover {
        border-color: #c9d5ff;
        background: #f4f7ff;
        color: var(--te-primary-dark);
    }

    .te-page .te-filter-btn.active {
        border-color: #3a57e8;
        background: #eef2ff;
        color: var(--te-primary-dark);
    }

    .te-page .te-filter-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        background: #f1f4fa;
        color: #667085;
        font-size: 10px;
        font-weight: 700;
    }

    .te-page .te-filter-btn.active .te-filter-count {
        background: #3a57e8;
        color: #fff;
    }

    .te-page .te-visible-count {
        margin-left: auto;
        color: var(--te-muted);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .te-page .te-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px;
        margin-bottom: 10px;
        border: 1px dashed #d5deff;
        border-radius: 12px;
        background: #f7f9ff;
        color: var(--te-primary-dark);
        font-size: 11.5px;
        font-weight: 600;
    }

    .te-page .te-spinner {
        width: 14px;
        height: 14px;
        border: 2px solid #c7d2ff;
        border-top-color: var(--te-primary);
        border-radius: 50%;
        animation: te-spin 0.8s linear infinite;
    }

    @keyframes te-spin {
        to { transform: rotate(360deg); }
    }

    /* Course cards */
    .te-page .te-course-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .te-page .te-course-card {
        padding: 16px;
        border: 1px solid var(--te-line);
        border-left-width: 4px;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(23, 32, 51, 0.02);
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .te-page .te-course-card:hover {
        border-color: #c9d5ff;
        box-shadow: 0 8px 24px rgba(58, 87, 232, 0.08);
    }

    .te-page .te-course-card[data-status="pending"] { border-left-color: #3a57e8; }
    .te-page .te-course-card[data-status="scheduled"] { border-left-color: #12b76a; }
    .te-page .te-course-card[data-status="unslotted"] { border-left-color: #f79009; }

    .te-page .te-course-top {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .te-page .te-course-identity {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
    }

    .te-page .te-course-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 52px;
        padding: 6px 9px;
        border-radius: 9px;
        background: #eef2ff;
        color: var(--te-primary-dark);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.03em;
        white-space: nowrap;
    }

    .te-page .te-course-name {
        margin: 0;
        color: var(--te-ink);
        font-size: 13px;
        font-weight: 700;
        line-height: 1.35;
    }

    .te-page .te-course-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 6px;
    }

    .te-page .te-meta-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 7px;
        border-radius: 999px;
        background: #f4f6fb;
        color: #475467;
        font-size: 10.5px;
        font-weight: 600;
    }

    .te-page .te-meta-tag.te-unassigned {
        background: #fff1f0;
        color: #b42318;
    }

    .te-page .te-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .te-page .te-badge-pending { background: #eef2ff; color: #2d46c9; }
    .te-page .te-badge-scheduled { background: #ecfdf3; color: #027a48; }
    .te-page .te-badge-unslotted { background: #fffaeb; color: #b54708; }

    .te-page .te-reason {
        display: inline-flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 10px;
        padding: 8px 10px;
        border: 1px solid #fde3a7;
        border-radius: 10px;
        background: #fffaeb;
        color: #b54708;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.4;
    }

    .te-page .te-course-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-top: 14px;
    }

    .te-page .te-course-panel {
        min-width: 0;
        padding: 11px 12px;
        border: 1px solid #edf0f6;
        border-radius: 12px;
        background: #fbfcfe;
    }

    .te-page .te-panel-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        color: #7a8699;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .te-page .te-panel-label i {
        color: var(--te-primary);
    }

    body.premium-ui.hope-ui .te-page .te-course-panel .form-control {
        height: 34px;
        padding: 4px 8px;
        border-radius: 8px;
        font-size: 11.5px;
    }

    .te-page .te-time-range {
        display: flex;
        align-items: flex-end;
        gap: 6px;
    }

    .te-page .te-mini-field {
        flex: 1 1 0;
        min-width: 0;
    }

    .te-page .te-mini-label {
        display: block;
        margin-bottom: 4px;
        color: #98a2b3;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .te-page .te-time-sep {
        padding-bottom: 9px;
        color: #98a2b3;
        font-size: 10px;
    }

    .te-page .te-day-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
    }

    body.premium-ui.hope-ui .te-page label.te-day-chip {
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 0;
        padding: 5px 6px;
        border: 1px solid #e4e9f2;
        border-radius: 8px;
        background: #fff;
        color: #475467;
        font-size: 10.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: border-color 0.2s, background 0.2s;
    }

    .te-page .te-day-chip input {
        width: 13px;
        height: 13px;
        margin: 0;
        accent-color: var(--te-primary);
    }

    .te-page .te-day-chip input:checked + span {
        color: var(--te-primary-dark);
        font-weight: 700;
    }

    .te-page .te-day-chip input:disabled {
        cursor: not-allowed;
        opacity: 0.65;
    }

    .te-page .te-rule-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-bottom: 9px;
    }

    body.premium-ui.hope-ui .te-page label.te-rule-switch {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #475467;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .te-page .te-rule-switch input {
        position: absolute;
        width: 0;
        height: 0;
        opacity: 0;
        pointer-events: none;
    }

    .te-page .te-room-list {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin: 8px 0 0;
        padding: 0;
        list-style: none;
        color: #475467;
        font-size: 11px;
    }

    .te-page .te-room-list li {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .te-page .te-room-list i {
        color: var(--te-primary);
    }

    .te-page .te-muted {
        color: #98a2b3;
        font-size: 11px;
        font-weight: 500;
    }

    .te-page .te-course-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px dashed #e8ecf3;
    }

    .te-page .te-course-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-left: auto;
    }

    .te-page .te-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px !important;
        border: 1px solid transparent !important;
        border-radius: 8px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1.2;
        box-shadow: none !important;
        transition: filter 0.2s, background 0.2s;
    }

    .te-page .te-btn:hover { filter: brightness(0.97); }
    .te-page .te-btn-danger { border-color: #fecdc9 !important; background: #fff5f4 !important; color: #b42318 !important; }
    .te-page .te-btn-ghost { border-color: #d9deea !important; background: #fff !important; color: #475467 !important; }
    .te-page .te-btn-warning { border-color: #fde3a7 !important; background: #fffaeb !important; color: #b54708 !important; }
    .te-page .te-btn-space { border-color: #d5deff !important; background: #eef2ff !important; color: var(--te-primary-dark) !important; margin-bottom: 2px; }

    .te-page .te-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 30px 20px;
        border: 1px dashed #d5deff;
        border-radius: 14px;
        background: #fbfcff;
        color: var(--te-muted);
        font-size: 11.5px;
        text-align: center;
    }

    .te-page .te-empty-state i {
        color: #98a2b3;
        font-size: 22px;
    }

    .te-page .te-empty-state strong {
        color: var(--te-ink);
        font-size: 13px;
    }

    /* Sticky action bar */
    .te-page .te-action-row,
    .te-page .te-action-col {
        display: contents;
    }

    .te-page .te-action-bar {
        position: sticky;
        bottom: 12px;
        z-index: 25;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border: 1px solid rgba(220, 228, 242, 0.95);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 12px 32px rgba(23, 32, 51, 0.12);
        backdrop-filter: blur(14px);
    }

    .te-page .te-action-note {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--te-muted);
        font-size: 11.5px;
        line-height: 1.4;
    }

    .te-page .te-action-note i {
        display: grid;
        place-items: center;
        flex: 0 0 auto;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #eef2ff;
        color: var(--te-primary);
    }

    .te-page .te-action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-left: auto;
    }

    body.premium-ui.hope-ui .te-page .te-action-buttons .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 40px;
        margin: 0;
        padding: 0 14px !important;
        border-radius: 11px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1;
        box-shadow: none !important;
    }

    .te-page .te-action-buttons .te-btn-primary {
        border: 0 !important;
        background: linear-gradient(135deg, #3a57e8, #5b6ef5) !important;
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(58, 87, 232, 0.22) !important;
    }

    .te-page .te-action-buttons .te-btn-soft {
        border: 1px solid #d5deff !important;
        background: #eef2ff !important;
        color: var(--te-primary-dark) !important;
    }

    .te-page .te-action-buttons .te-btn-outline {
        border: 1px solid #d9deea !important;
        background: #fff !important;
        color: #475467 !important;
    }

    @media (max-width: 1100px) {
        .te-page .te-course-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 860px) {
        .te-page .te-overview {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .te-page .te-criteria-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .te-page .te-overview h2 {
            font-size: 20px;
        }

        .te-page .te-subnav {
            top: 54px;
            padding: 6px;
        }

        .te-page .te-subnav-meta {
            display: none;
        }

        .te-page .te-subnav-link {
            padding: 8px 10px;
            font-size: 11px;
        }

        body.premium-ui.hope-ui .te-page .hope-card-head,
        body.premium-ui.hope-ui .te-page .hope-preset-body {
            padding: 16px;
        }

        .te-page .te-course-grid {
            grid-template-columns: 1fr;
        }

        .te-page .te-course-foot {
            align-items: stretch;
        }

        .te-page .te-course-actions {
            margin-left: 0;
        }

        .te-page .te-visible-count {
            margin-left: 0;
            width: 100%;
        }

        .te-page .te-action-bar {
            bottom: 8px;
            padding: 10px;
        }

        .te-page .te-action-note {
            display: none;
        }

        .te-page .te-action-buttons {
            width: 100%;
            margin-left: 0;
        }

        body.premium-ui.hope-ui .te-page .te-action-buttons .btn {
            flex: 1 1 auto;
            height: 36px;
            padding: 0 10px !important;
            font-size: 11px !important;
        }
    }
</style>
