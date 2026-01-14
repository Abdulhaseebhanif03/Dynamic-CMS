@extends('admin.layouts.app')

@section('title', 'Content Manager')

@section('styles')
<style>
    /* Content Manager - Clean WordPress Style */

    /* Search and Filter Bar */
    .cm-filter-bar {
        background: var(--white);
        padding: 16px 20px;
        border-radius: 8px;
        border: 1px solid var(--border-light);
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }

    .cm-search-input {
        border: 1px solid var(--border-color);
        border-radius: 4px;
        padding: 10px 14px 10px 40px;
        width: 100%;
        font-size: 14px;
        background: #fafafa;
        transition: all 0.2s ease;
    }

    .cm-search-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(179, 9, 9, 0.1);
        background: var(--white);
    }

    .cm-search-wrapper {
        position: relative;
    }

    .cm-search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 14px;
    }

    /* Page Cards */
    .cm-page-card {
        background: var(--white);
        border-radius: 8px;
        border: 1px solid var(--border-light);
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        transition: box-shadow 0.2s ease;
    }

    .cm-page-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .cm-page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%) !important;
        color: white;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .cm-page-header:hover {
        background: linear-gradient(135deg, var(--primary-dark) 0%, #7a0606 100%);
        color:var(--white);
    }

    .cm-page-header .cm-accordion-icon {
        font-size: 14px;
        transition: transform 0.3s ease;
    }

    .cm-page-card.expanded .cm-page-header .cm-accordion-icon {
        transform: rotate(180deg);
    }

    .cm-page-title {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cm-page-title i {
        opacity: 0.9;
    }

    .cm-page-slug {
        font-size: 12px;
        opacity: 0.8;
        margin-top: 4px;
        font-weight: 400;
    }

    .cm-page-stats {
        display: flex;
        gap: 20px;
        font-size: 13px;
        align-items: center;
    }

    .cm-stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.15);
        padding: 6px 12px;
        border-radius: 4px;
    }

    /* Accordion Body */
    .cm-page-body {
        padding: 0;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }

    .cm-page-card.expanded .cm-page-body {
        max-height: 5000px;
        transition: max-height 0.5s ease-in;
    }

    /* Section Item */
    .cm-section-item {
        border-bottom: 1px solid var(--border-light);
        transition: all 0.15s ease;
    }

    .cm-section-item:last-child {
        border-bottom: none;
    }

    .cm-section-item:hover {
        background: #fafbfc;
    }

    .cm-section-header {
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        gap: 15px;
    }

    .cm-section-info {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1;
        min-width: 0;
    }

    .cm-section-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: linear-gradient(135deg, #f0f2f5 0%, #e8eaed 100%);
        border: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 16px;
        flex-shrink: 0;
    }

    .cm-section-details {
        min-width: 0;
        flex: 1;
    }

    .cm-section-details h4 {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--heading-color);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cm-section-meta {
        font-size: 12px;
        color: var(--text-light);
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cm-section-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .cm-section-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
    }

    /* Toggle Switch */
    .cm-toggle {
        position: relative;
        width: 48px;
        height: 24px;
        display: inline-block;
    }

    .cm-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .cm-toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccd0d4;
        transition: 0.25s;
        border-radius: 24px;
    }

    .cm-toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.25s;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }

    .cm-toggle input:checked + .cm-toggle-slider {
        background-color: var(--success-color);
    }

    .cm-toggle input:checked + .cm-toggle-slider:before {
        transform: translateX(24px);
    }

    /* Status Badge */
    .cm-status-badge {
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .cm-status-badge.active {
        background: #e6f7e9;
        color: #1e7e34;
    }

    .cm-status-badge.inactive {
        background: #fef0f0;
        color: #c92a2a;
    }

    .cm-status-badge i {
        font-size: 10px;
    }

    /* Section Content (Expandable) */
    .cm-section-content {
        padding: 0 20px 20px 76px;
        display: none;
        background: #f9fafb;
        border-top: 1px solid var(--border-light);
    }

    .cm-section-content.show {
        display: block;
    }

    .cm-section-content-inner {
        padding-top: 16px;
    }

    .cm-content-title {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-light);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Image Gallery */
    .cm-image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 12px;
    }

    .cm-gallery-item {
        position: relative;
        border-radius: 6px;
        overflow: hidden;
        border: 2px solid transparent;
        aspect-ratio: 1;
        background: var(--white);
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        transition: all 0.2s ease;
    }

    .cm-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cm-gallery-item:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .cm-gallery-label {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        color: white;
        padding: 20px 6px 6px;
        font-size: 10px;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Expand Button */
    .cm-expand-btn {
        background: #f0f2f5;
        border: 1px solid var(--border-light);
        color: var(--text-light);
        font-size: 12px;
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        transition: all 0.2s;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cm-expand-btn:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    .cm-expand-btn.expanded {
        transform: rotate(180deg);
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    /* Filter Chips */
    .cm-filter-chip {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        background: var(--white);
        border: 1px solid var(--border-color);
        cursor: pointer;
        transition: all 0.2s;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-color);
    }

    .cm-filter-chip:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: #fff5f5;
    }

    .cm-filter-chip.active {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: white;
    }

    .cm-filter-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }

    .cm-filter-label {
        font-size: 13px;
        color: var(--text-light);
        margin-right: 4px;
    }

    /* Empty State */
    .cm-empty-state {
        text-align: center;
        padding: 80px 20px;
        color: var(--text-light);
        background: var(--white);
        border-radius: 8px;
        border: 1px solid var(--border-light);
    }

    .cm-empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        color: #ddd;
    }

    .cm-empty-state h3 {
        font-size: 18px;
        color: var(--heading-color);
        margin-bottom: 8px;
        font-weight: 600;
    }

    .cm-empty-state p {
        margin: 0;
        color: var(--text-light);
    }

    /* No images state */
    .cm-no-images {
        text-align: center;
        padding: 30px;
        color: var(--text-light);
        background: var(--white);
        border-radius: 6px;
        border: 1px dashed var(--border-color);
    }

    .cm-no-images i {
        font-size: 32px;
        color: #ddd;
        margin-bottom: 10px;
    }

    /* More images indicator */
    .cm-more-images {
        text-align: center;
        padding: 12px;
        background: var(--white);
        border-radius: 6px;
        font-size: 12px;
        color: var(--text-light);
        margin-top: 12px;
        border: 1px solid var(--border-light);
    }

    /* Edit Button */
    .cm-edit-btn {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
        color: white;
        font-size: 12px;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 6px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .cm-edit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(179, 9, 9, 0.3);
    }

    /* Section Editor Modal */
    .se-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.6);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .se-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .se-modal {
        background: var(--white);
        border-radius: 12px;
        width: 90%;
        max-width: 900px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        transform: translateY(20px);
        transition: transform 0.3s ease;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .se-modal-overlay.active .se-modal {
        transform: translateY(0);
    }

    .se-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border-radius: 12px 12px 0 0;
    }

    .se-modal-title {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .se-modal-close {
        background: rgba(255,255,255,0.2);
        border: none;
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .se-modal-close:hover {
        background: rgba(255,255,255,0.3);
        transform: rotate(90deg);
    }

    .se-modal-body {
        padding: 24px;
        overflow-y: auto;
        flex: 1;
    }

    .se-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--border-light);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #f8f9fa;
        border-radius: 0 0 12px 12px;
    }

    /* Form Fields */
    .se-field-group {
        margin-bottom: 20px;
    }

    .se-field-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--heading-color);
        margin-bottom: 8px;
        text-transform: capitalize;
    }

    .se-field-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.2s;
        background: #fafafa;
    }

    .se-field-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(179, 9, 9, 0.1);
        background: white;
    }

    .se-field-textarea {
        min-height: 100px;
        resize: vertical;
    }

    /* Image Field */
    .se-image-field {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .se-image-preview {
        width: 100px;
        height: 100px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid var(--border-light);
        flex-shrink: 0;
        background: #f0f0f0;
    }

    .se-image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .se-image-controls {
        flex: 1;
    }

    .se-image-path {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 13px;
        margin-bottom: 8px;
        background: #fafafa;
    }

    .se-image-btns {
        display: flex;
        gap: 8px;
    }

    .se-btn-browse {
        padding: 8px 16px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .se-btn-browse:hover {
        background: var(--primary-dark);
    }

    /* Color Picker */
    .se-color-field {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .se-color-preview {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: 2px solid var(--border-light);
        cursor: pointer;
    }

    .se-color-picker-wrap {
        position: relative;
        flex: 1;
    }

    .se-global-colors {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .se-global-color {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s;
    }

    .se-global-color:hover {
        transform: scale(1.15);
        border-color: var(--primary-color);
    }

    .se-global-color.selected {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(179, 9, 9, 0.2);
    }

    /* Icon Picker */
    .se-icon-field {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .se-icon-preview {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        background: #f0f2f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: var(--primary-color);
        border: 1px solid var(--border-light);
    }

    /* Repeater Fields */
    .se-repeater {
        border: 1px solid var(--border-light);
        border-radius: 8px;
        overflow: hidden;
    }

    .se-repeater-header {
        background: #f0f2f5;
        padding: 12px 16px;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .se-repeater-items {
        padding: 12px;
    }

    .se-repeater-item {
        background: #fafbfc;
        border: 1px solid var(--border-light);
        border-radius: 6px;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .se-repeater-item:last-child {
        margin-bottom: 0;
    }

    .se-repeater-item-header {
        padding: 10px 14px;
        background: #f5f6f8;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        border-bottom: 1px solid var(--border-light);
    }

    .se-repeater-item-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--heading-color);
    }

    .se-repeater-item-actions {
        display: flex;
        gap: 6px;
    }

    .se-repeater-item-btn {
        padding: 4px 8px;
        background: transparent;
        border: 1px solid var(--border-light);
        border-radius: 4px;
        cursor: pointer;
        font-size: 11px;
        color: var(--text-light);
        transition: all 0.2s;
    }

    .se-repeater-item-btn:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .se-repeater-item-btn.delete:hover {
        background: #dc3545;
        border-color: #dc3545;
    }

    .se-repeater-item-content {
        padding: 14px;
        display: none;
    }

    .se-repeater-item-content.show {
        display: block;
    }

    .se-btn-add-item {
        width: 100%;
        padding: 10px;
        background: transparent;
        border: 2px dashed var(--border-color);
        border-radius: 6px;
        color: var(--text-light);
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 12px;
    }

    .se-btn-add-item:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: rgba(179, 9, 9, 0.05);
    }

    /* Group Fields */
    .se-group {
        border: 1px solid var(--border-light);
        border-radius: 8px;
        padding: 16px;
        background: #fafbfc;
    }

    .se-group-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 16px;
        color: var(--heading-color);
        text-transform: capitalize;
    }

    /* Toggle Switch */
    .se-toggle-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Buttons */
    .se-btn {
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .se-btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
    }

    .se-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(179, 9, 9, 0.3);
    }

    .se-btn-secondary {
        background: white;
        color: var(--heading-color);
        border: 1px solid var(--border-color);
    }

    .se-btn-secondary:hover {
        background: #f0f2f5;
    }

    /* Loading State */
    .se-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px;
        color: var(--text-light);
    }

    .se-loading i {
        animation: spin 1s linear infinite;
        font-size: 24px;
        margin-right: 12px;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Media Browser Modal */
    .mb-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .mb-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .mb-modal {
        background: var(--white);
        border-radius: 12px;
        width: 90%;
        max-width: 1000px;
        max-height: 85vh;
        display: flex;
        flex-direction: column;
    }

    .mb-modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .mb-modal-body {
        padding: 20px;
        overflow-y: auto;
        flex: 1;
    }

    .mb-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 16px;
    }

    .mb-item {
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 3px solid transparent;
        cursor: pointer;
        transition: all 0.2s;
        background: #f0f0f0;
    }

    .mb-item:hover {
        border-color: var(--primary-color);
        transform: scale(1.02);
    }

    .mb-item.selected {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(179, 9, 9, 0.2);
    }

    .mb-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mb-modal-footer {
        padding: 16px 20px;
        border-top: 1px solid var(--border-light);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    /* Upload Area */
    .mb-upload-area {
        border: 2px dashed var(--border-color);
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        margin-bottom: 20px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .mb-upload-area:hover {
        border-color: var(--primary-color);
        background: rgba(179, 9, 9, 0.02);
    }

    .mb-upload-area i {
        font-size: 36px;
        color: #ccc;
        margin-bottom: 12px;
    }

    /* Add Section Button */
    .cm-add-section-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px 20px;
        background: transparent;
        border: 2px dashed var(--border-color);
        border-radius: 8px;
        color: var(--text-light);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 0;
    }

    .cm-add-section-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: rgba(179, 9, 9, 0.02);
    }

    .cm-add-section-btn i {
        font-size: 16px;
    }

    /* Delete Section Button */
    .cm-delete-btn {
        background: transparent;
        border: 1px solid #dc3545;
        color: #dc3545;
        font-size: 12px;
        cursor: pointer;
        padding: 6px 10px;
        border-radius: 6px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .cm-delete-btn:hover {
        background: #dc3545;
        color: white;
    }

    /* Add Section Modal */
    .as-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.6);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .as-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .as-modal {
        background: var(--white);
        border-radius: 12px;
        width: 90%;
        max-width: 800px;
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        transform: translateY(20px);
        transition: transform 0.3s ease;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .as-modal-overlay.active .as-modal {
        transform: translateY(0);
    }

    .as-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border-radius: 12px 12px 0 0;
    }

    .as-modal-title {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .as-modal-close {
        background: rgba(255,255,255,0.2);
        border: none;
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .as-modal-close:hover {
        background: rgba(255,255,255,0.3);
        transform: rotate(90deg);
    }

    .as-modal-body {
        padding: 24px;
        overflow-y: auto;
        flex: 1;
    }

    .as-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--border-light);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #f8f9fa;
        border-radius: 0 0 12px 12px;
    }

    /* Search in modal */
    .as-search-wrapper {
        position: relative;
        margin-bottom: 20px;
    }

    .as-search-input {
        width: 100%;
        padding: 12px 16px 12px 44px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        background: #fafafa;
        transition: all 0.2s;
    }

    .as-search-input:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        background: white;
    }

    .as-search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 14px;
    }

    /* Category Filter Chips */
    .as-category-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .as-category-chip {
        padding: 6px 14px;
        border-radius: 20px;
        background: #f0f2f5;
        border: 1px solid transparent;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-color);
        cursor: pointer;
        transition: all 0.2s;
    }

    .as-category-chip:hover {
        border-color: #10b981;
        color: #10b981;
    }

    .as-category-chip.active {
        background: #10b981;
        color: white;
        border-color: #10b981;
    }

    /* Templates Grid */
    .as-templates-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
        max-height: 400px;
        overflow-y: auto;
        padding: 4px;
    }

    .as-template-card {
        border: 2px solid var(--border-light);
        border-radius: 10px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: white;
    }

    .as-template-card:hover {
        border-color: #10b981;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .as-template-card.selected {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.05);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    .as-template-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        font-size: 20px;
        color: #10b981;
    }

    .as-template-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--heading-color);
        margin-bottom: 4px;
    }

    .as-template-category {
        font-size: 11px;
        color: #10b981;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .as-template-desc {
        font-size: 12px;
        color: var(--text-light);
        line-height: 1.4;
    }

    /* Section Key Input */
    .as-section-key-group {
        margin-top: 20px;
        padding: 16px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid var(--border-light);
        display: none;
    }

    .as-section-key-group.show {
        display: block;
    }

    .as-section-key-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--heading-color);
        margin-bottom: 8px;
        display: block;
    }

    .as-section-key-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 14px;
        font-family: monospace;
        background: white;
    }

    .as-section-key-input:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .as-section-key-hint {
        font-size: 11px;
        color: var(--text-light);
        margin-top: 6px;
    }

    /* Empty state */
    .as-empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-light);
    }

    .as-empty-state i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 12px;
    }

    /* Image Gallery Field */
    .se-image-gallery {
        border: 1px solid var(--border-light);
        border-radius: 8px;
        padding: 16px;
        background: #fafbfc;
    }

    .se-image-gallery-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .se-image-gallery-count {
        font-size: 13px;
        color: var(--text-light);
    }

    .se-image-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 12px;
        margin-bottom: 12px;
    }

    .se-gallery-image-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid var(--border-light);
        background: #f0f0f0;
    }

    .se-gallery-image-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .se-gallery-image-item:hover .se-gallery-image-overlay {
        opacity: 1;
    }

    .se-gallery-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        opacity: 0;
        transition: opacity 0.2s;
    }

    .se-gallery-image-overlay button {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: white;
        color: var(--heading-color);
        cursor: pointer;
        font-size: 12px;
        transition: all 0.2s;
    }

    .se-gallery-image-overlay button:hover {
        transform: scale(1.1);
    }

    .se-gallery-image-overlay button.delete {
        background: #dc3545;
        color: white;
    }

    .se-gallery-add-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px;
        background: white;
        border: 2px dashed var(--border-color);
        border-radius: 8px;
        color: var(--text-light);
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .se-gallery-add-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    /* Multi-select mode for media browser */
    .mb-item.multi-selected {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .mb-item.multi-selected::after {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        top: 8px;
        right: 8px;
        width: 24px;
        height: 24px;
        background: #10b981;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .mb-multi-select-info {
        background: #10b981;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Drag & Drop Sorting */
    .cm-drag-handle {
        cursor: grab;
        padding: 8px 12px;
        color: #999;
        font-size: 14px;
        display: flex;
        align-items: center;
        transition: color 0.2s;
    }

    .cm-drag-handle:hover {
        color: var(--primary-color);
    }

    .cm-drag-handle:active {
        cursor: grabbing;
    }

    .cm-section-item.sortable-ghost {
        opacity: 0.4;
        background: #f0f4ff;
    }

    .cm-section-item.sortable-chosen {
        background: #fff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        z-index: 10;
    }

    .cm-section-item.sortable-drag {
        opacity: 1;
    }

    .cm-sections-sortable {
        min-height: 50px;
    }

    .cm-reorder-info {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-bottom: 1px solid #bae6fd;
        font-size: 12px;
        color: #0369a1;
    }

    .cm-reorder-info i {
        color: #0ea5e9;
    }
</style>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-layer-group"></i>Content Manager</h1>
        <p>Manage page sections and content visibility</p>
    </div>

    <!-- Success Message -->
    <div id="successMessage" class="alert alert-custom alert-success" style="display: none;">
        <i class="fas fa-check-circle me-2"></i><span id="successText"></span>
    </div>

    <!-- Pages Content -->

    <!-- Filter Bar -->
    <div class="cm-filter-bar">
        <div class="row align-items-center g-3">
            <div class="col-lg-5">
                <div class="cm-search-wrapper">
                    <i class="fas fa-search cm-search-icon"></i>
                    <input type="text" id="searchInput" class="cm-search-input" placeholder="Search pages or sections...">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="cm-filter-group justify-content-lg-end">
                    <span class="cm-filter-label">Filter:</span>
                    <span class="cm-filter-chip active" data-filter="all">All Pages</span>
                    <span class="cm-filter-chip" data-filter="home">Home</span>
                    <span class="cm-filter-chip" data-filter="departments">Departments</span>
                    <span class="cm-filter-chip" data-filter="pages">Other Pages</span>
                    <span class="cm-filter-chip" data-filter="course">Courses</span>
                    <span class="cm-filter-chip" data-filter="about">About</span>
                    <span class="cm-filter-chip" data-filter="blog">Blog</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pages Content -->
    <div id="pagesContainer">
        @forelse($pages as $pageSlug => $page)
        @php
            $pageType = 'pages';
            if (strpos($pageSlug, '/') !== false) {
                $directory = explode('/', $pageSlug)[0];
                if ($directory === 'departments') {
                    $pageType = 'departments';
                } elseif ($directory === 'courses') {
                    $pageType = 'course';
                } elseif ($directory === 'blogs') {
                    $pageType = 'blog';
                }
            } elseif (strpos($pageSlug, 'home') !== false) {
                $pageType = 'home';
            } elseif (strpos($pageSlug, 'about') !== false) {
                $pageType = 'about';
            }
        @endphp
        <div class="cm-page-card" data-page="{{ $pageSlug }}" data-page-slug="{{ Str::slug($pageSlug) }}" data-page-type="{{ $pageType }}">
            <div class="cm-page-header" onclick="togglePageAccordion(this)" @if($pageType === 'departments') style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);" @endif>
                <div>
                    <h2 class="cm-page-title">
                        <i class="fas fa-{{ $pageType === 'departments' ? 'university' : 'file-alt' }}"></i>{{ $page['title'] }}
                    </h2>
                    <div class="cm-page-slug">{{ $pageSlug }}</div>
                </div>
                <div class="cm-page-stats">
                    <div class="cm-stat-item">
                        <i class="fas fa-layer-group"></i>
                        <span>{{ count($page['sections']) }} Sections</span>
                    </div>
                    <div class="cm-stat-item">
                        <i class="fas fa-eye"></i>
                        <span id="visible-count-{{ Str::slug($pageSlug) }}">
                            {{ collect($page['sections'])->filter(function($section) {
                                return ($section['visible'] ?? true) == true;
                            })->count() }} Visible
                        </span>
                    </div>
                    <div class="cm-accordion-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>

            <div class="cm-page-body cm-sections-sortable" data-page="{{ $pageSlug }}">
                <!-- Reorder Info -->
                <div class="cm-reorder-info" style="margin: -1px -1px 0 -1px; border-radius: 0;">
                    <i class="fas fa-arrows-alt"></i>
                    <span>Drag sections by the grip icon to reorder</span>
                </div>

                @foreach($page['sections'] as $sectionKey => $section)
                <div class="cm-section-item" data-section="{{ $sectionKey }}">
                    <div class="cm-section-header" onclick="toggleSection(this)">
                        <div class="cm-section-info">
                            <div class="cm-drag-handle" onclick="event.stopPropagation();" title="Drag to reorder">
                                <i class="fas fa-grip-vertical"></i>
                            </div>
                            <div class="cm-section-icon">
                                <i class="fas fa-puzzle-piece"></i>
                            </div>
                            <div class="cm-section-details">
                                <h4>{{ ucfirst(str_replace('_', ' ', $sectionKey)) }}</h4>
                                <div class="cm-section-meta">
                                    @php
                                        $images = [];
                                        $sectionData = isset($section['data']) ? $section['data'] : $section;
                                        array_walk_recursive($sectionData, function($value, $key) use (&$images) {
                                            if (is_string($value) && (
                                                strpos($value, '.jpg') !== false ||
                                                strpos($value, '.png') !== false ||
                                                strpos($value, '.svg') !== false ||
                                                strpos($value, '.gif') !== false ||
                                                strpos($value, '.webp') !== false ||
                                                strpos($value, 'assets/img') !== false ||
                                                (strpos($key, 'image') !== false && strpos($value, 'http') === false) ||
                                                (strpos($key, 'icon') !== false && strpos($value, 'http') === false)
                                            )) {
                                                if (!in_array($value, $images)) {
                                                    $images[] = $value;
                                                }
                                            }
                                        });
                                    @endphp
                                    <span class="cm-section-meta-item">
                                        <i class="fas fa-image"></i> {{ count($images) }} images
                                    </span>
                                    <span class="cm-status-badge {{ ($section['visible'] ?? true) ? 'active' : 'inactive' }}">
                                        <i class="fas fa-{{ ($section['visible'] ?? true) ? 'eye' : 'eye-slash' }}"></i>
                                        {{ ($section['visible'] ?? true) ? 'Visible' : 'Hidden' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="cm-section-actions">
                            <button class="cm-edit-btn" onclick="event.stopPropagation(); openSectionEditor('{{ $pageSlug }}', '{{ $sectionKey }}')" title="Edit Content">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="cm-delete-btn" onclick="event.stopPropagation(); deleteSection('{{ $pageSlug }}', '{{ $sectionKey }}')" title="Delete Section">
                                <i class="fas fa-trash"></i>
                            </button>
                            <label class="cm-toggle" onclick="event.stopPropagation()">
                                <input type="checkbox"
                                       class="section-toggle"
                                       data-page="{{ $pageSlug }}"
                                       data-section="{{ $sectionKey }}"
                                       {{ ($section['visible'] ?? true) ? 'checked' : '' }}
                                       onchange="updateSectionVisibility(this)">
                                <span class="cm-toggle-slider"></span>
                            </label>
                            <button class="cm-expand-btn" onclick="event.stopPropagation(); toggleSection(this.closest('.cm-section-header'))">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>

                    <div class="cm-section-content">
                        <div class="cm-section-content-inner">
                            @if(count($images) > 0)
                            <div class="cm-content-title">
                                <i class="fas fa-images"></i> Section Images
                            </div>
                            <div class="cm-image-gallery">
                                @foreach(array_slice($images, 0, 12) as $index => $image)
                                <div class="cm-gallery-item">
                                    <img src="/{{ $image }}" alt="Section Image {{ $index + 1 }}"
                                         onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect width=%22120%22 height=%22120%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2212%22%3ENo Image%3C/text%3E%3C/svg%3E'">
                                    <div class="cm-gallery-label">{{ basename($image) }}</div>
                                </div>
                                @endforeach
                            </div>
                            @if(count($images) > 12)
                            <div class="cm-more-images">
                                <i class="fas fa-info-circle me-1"></i> Showing first 12 of {{ count($images) }} images
                            </div>
                            @endif
                            @else
                            <div class="cm-no-images">
                                <i class="fas fa-image"></i>
                                <p class="mb-0">No images in this section</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Add Section Button -->
                <div class="cm-section-item" style="border-bottom: none; background: transparent;">
                    <button class="cm-add-section-btn" onclick="openAddSectionModal('{{ $pageSlug }}')">
                        <i class="fas fa-plus-circle"></i> Add New Section
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="cm-empty-state">
            <i class="fas fa-folder-open"></i>
            <h3>No Pages Found</h3>
            <p>No page content files were found in the storage directory.</p>
        </div>
        @endforelse
    </div>

    </div>

    <!-- Section Editor Modal -->
    <div id="sectionEditorModal" class="se-modal-overlay">
        <div class="se-modal">
            <div class="se-modal-header">
                <h3 class="se-modal-title">
                    <i class="fas fa-edit"></i>
                    <span id="seModalTitle">Edit Section</span>
                </h3>
                <button class="se-modal-close" onclick="closeSectionEditor()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="se-modal-body" id="seModalBody">
                <div class="se-loading">
                    <i class="fas fa-spinner"></i> Loading section content...
                </div>
            </div>
            <div class="se-modal-footer">
                <button class="se-btn se-btn-secondary" onclick="closeSectionEditor()">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button class="se-btn se-btn-primary" onclick="saveSectionContent()">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>

    <!-- Media Browser Modal -->
    <div id="mediaBrowserModal" class="mb-modal-overlay">
        <div class="mb-modal">
            <div class="mb-modal-header">
                <h3 style="margin: 0; font-size: 16px;"><i class="fas fa-images me-2"></i>Media Library</h3>
                <button class="se-modal-close" onclick="closeMediaBrowser()" style="background: #f0f2f5; color: #333;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-modal-body" id="mbModalBody">
                <div class="mb-upload-area" onclick="document.getElementById('mbFileUpload').click()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p style="margin: 0; color: #666;">Click to upload or drag and drop</p>
                    <input type="file" id="mbFileUpload" accept="image/*" style="display: none;" onchange="uploadMediaFile(this)">
                </div>
                <div class="mb-grid" id="mbImageGrid">
                    <!-- Images will be loaded here -->
                </div>
            </div>
            <div class="mb-modal-footer">
                <button class="se-btn se-btn-secondary" onclick="closeMediaBrowser()">Cancel</button>
                <button class="se-btn se-btn-primary" onclick="selectMediaImage()">
                    <i class="fas fa-check"></i> Select Image
                </button>
            </div>
        </div>
    </div>

    <!-- Add Section Modal -->
    <div id="addSectionModal" class="as-modal-overlay">
        <div class="as-modal">
            <div class="as-modal-header">
                <h3 class="as-modal-title">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add New Section</span>
                </h3>
                <button class="as-modal-close" onclick="closeAddSectionModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="as-modal-body">
                <!-- Search -->
                <div class="as-search-wrapper">
                    <i class="fas fa-search as-search-icon"></i>
                    <input type="text" id="asSearchInput" class="as-search-input" placeholder="Search templates...">
                </div>

                <!-- Category Filter -->
                <div class="as-category-chips" id="asCategoryChips">
                    <span class="as-category-chip active" data-category="all">All</span>
                    <!-- Categories will be populated dynamically -->
                </div>

                <!-- Templates Grid -->
                <div class="as-templates-grid" id="asTemplatesGrid">
                    <div class="se-loading">
                        <i class="fas fa-spinner"></i> Loading templates...
                    </div>
                </div>

                <!-- Section Key Input -->
                <div class="as-section-key-group" id="asSectionKeyGroup">
                    <label class="as-section-key-label">Section Key (Unique Identifier)</label>
                    <input type="text" id="asSectionKeyInput" class="as-section-key-input" placeholder="e.g., new_hero_section">
                    <p class="as-section-key-hint">Use lowercase letters, numbers, and underscores only. This will be used to identify the section.</p>
                </div>
            </div>
            <div class="as-modal-footer">
                <button class="se-btn se-btn-secondary" onclick="closeAddSectionModal()">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button class="se-btn se-btn-primary" id="asAddBtn" onclick="addNewSection()" disabled style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="fas fa-plus"></i> Add Section
                </button>
            </div>
        </div>
    </div>

    <!-- SortableJS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <!-- Store global colors data -->
    <script>
        const globalColors = @json($globalColors ?? []);
    </script>
@endsection

@section('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Section Editor State
    let currentPage = null;
    let currentSection = null;
    let currentSectionContent = null;
    let currentSchema = null;
    let mediaTargetInput = null;
    let selectedMediaImage = null;

    // =============================================
    // PAGE ACCORDION FUNCTIONS
    // =============================================

    function togglePageAccordion(header) {
        const card = header.closest('.cm-page-card');
        const wasExpanded = card.classList.contains('expanded');

        // Close all other accordions (optional - remove if you want multiple open)
        // document.querySelectorAll('.cm-page-card.expanded').forEach(c => {
        //     if (c !== card) c.classList.remove('expanded');
        // });

        // Toggle this accordion
        card.classList.toggle('expanded');

        // Initialize Sortable if not already done and now expanded
        if (!wasExpanded && card.classList.contains('expanded')) {
            initSortableForCard(card);
        }
    }

    // Expand a specific page by slug
    function expandPage(pageSlug) {
        const card = document.querySelector(`.cm-page-card[data-page="${pageSlug}"]`);
        if (card && !card.classList.contains('expanded')) {
            card.classList.add('expanded');
            initSortableForCard(card);
        }
    }

    // Section item toggle (images preview)
    function toggleSection(header) {
        const content = header.closest('.cm-section-item').querySelector('.cm-section-content');
        const expandBtn = header.querySelector('.cm-expand-btn');
        content.classList.toggle('show');
        expandBtn.classList.toggle('expanded');
    }

    async function updateSectionVisibility(checkbox) {
        const page = checkbox.dataset.page;
        const section = checkbox.dataset.section;
        const visible = checkbox.checked;

        try {
            const response = await fetch('/admin/content-manager/update-visibility', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ page, section, visible })
            });

            const data = await response.json();

            if (data.success) {
                const sectionItem = checkbox.closest('.cm-section-item');
                const statusBadge = sectionItem.querySelector('.cm-status-badge');

                if (visible) {
                    statusBadge.classList.remove('inactive');
                    statusBadge.classList.add('active');
                    statusBadge.innerHTML = '<i class="fas fa-eye"></i> Visible';
                } else {
                    statusBadge.classList.remove('active');
                    statusBadge.classList.add('inactive');
                    statusBadge.innerHTML = '<i class="fas fa-eye-slash"></i> Hidden';
                }

                updateVisibleCount(page);
                showSuccess(`Section ${visible ? 'shown' : 'hidden'} successfully`);
            } else {
                checkbox.checked = !visible;
                alert('Failed to update section visibility');
            }
        } catch (error) {
            console.error('Error:', error);
            checkbox.checked = !visible;
            alert('An error occurred while updating section visibility');
        }
    }

    function updateVisibleCount(page) {
        const pageCard = document.querySelector(`.cm-page-card[data-page="${page}"]`);
        if (!pageCard) return;
        const toggles = pageCard.querySelectorAll('.section-toggle:checked');
        const pageSlug = pageCard.dataset.pageSlug;
        const countElement = document.getElementById(`visible-count-${pageSlug}`);
        if (countElement) {
            countElement.textContent = `${toggles.length} Visible`;
        }
    }

    function showSuccess(message) {
        const successDiv = document.getElementById('successMessage');
        const successText = document.getElementById('successText');
        if (successDiv && successText) {
            successText.textContent = message;
            successDiv.style.display = 'flex';
            setTimeout(() => {
                successDiv.style.display = 'none';
            }, 3000);
        }
    }

    // =============================================
    // SECTION EDITOR FUNCTIONS
    // =============================================

    async function openSectionEditor(page, section) {
        currentPage = page;
        currentSection = section;

        const modal = document.getElementById('sectionEditorModal');
        const modalBody = document.getElementById('seModalBody');
        const modalTitle = document.getElementById('seModalTitle');

        modalTitle.textContent = `Edit: ${formatLabel(section)}`;
        modalBody.innerHTML = '<div class="se-loading"><i class="fas fa-spinner"></i> Loading section content...</div>';
        modal.classList.add('active');

        try {
            const response = await fetch('/admin/content-manager/get-section', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ page, section })
            });

            const data = await response.json();

            if (data.success) {
                currentSectionContent = data.content;
                currentSchema = data.schema;
                renderSectionEditor(data.content.data, data.schema);
            } else {
                modalBody.innerHTML = `<div class="se-loading" style="color: #dc3545;"><i class="fas fa-exclamation-circle"></i> ${data.message}</div>`;
            }
        } catch (error) {
            console.error('Error:', error);
            modalBody.innerHTML = '<div class="se-loading" style="color: #dc3545;"><i class="fas fa-exclamation-circle"></i> Failed to load section content</div>';
        }
    }

    function closeSectionEditor() {
        const modal = document.getElementById('sectionEditorModal');
        modal.classList.remove('active');
        currentPage = null;
        currentSection = null;
        currentSectionContent = null;
        currentSchema = null;
    }

    function renderSectionEditor(data, schema) {
        const modalBody = document.getElementById('seModalBody');
        let html = '';

        for (const [key, fieldSchema] of Object.entries(schema)) {
            html += renderField(key, fieldSchema, `data.${key}`);
        }

        modalBody.innerHTML = html;
    }

    function renderField(key, fieldSchema, path) {
        const label = formatLabel(key);
        const value = fieldSchema.value;
        const type = fieldSchema.type;
        const fieldId = path.replace(/\./g, '_').replace(/\[/g, '_').replace(/\]/g, '');

        switch (type) {
            case 'text':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <input type="text" class="se-field-input" data-path="${path}" value="${escapeHtml(value || '')}" />
                    </div>
                `;

            case 'textarea':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <textarea class="se-field-input se-field-textarea" data-path="${path}">${escapeHtml(value || '')}</textarea>
                    </div>
                `;

            case 'number':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <input type="number" class="se-field-input" data-path="${path}" value="${value || ''}" />
                    </div>
                `;

            case 'url':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <input type="text" class="se-field-input" data-path="${path}" value="${escapeHtml(value || '')}" placeholder="https:// or /" />
                    </div>
                `;

            case 'image':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <div class="se-image-field">
                            <div class="se-image-preview">
                                <img src="/${value || 'assets/img/placeholder.jpg'}" alt="Preview" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Crect width=%22100%22 height=%22100%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2210%22%3ENo Image%3C/text%3E%3C/svg%3E'" />
                            </div>
                            <div class="se-image-controls">
                                <input type="text" class="se-image-path se-field-input" data-path="${path}" value="${escapeHtml(value || '')}" />
                                <div class="se-image-btns">
                                    <button type="button" class="se-btn-browse" onclick="openMediaBrowser('${path}')">
                                        <i class="fas fa-folder-open"></i> Browse
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

            case 'color':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <div class="se-color-field">
                            <input type="color" class="se-color-preview" data-path="${path}" value="${value || '#ffffff'}" onchange="updateColorInput(this)" />
                            <div class="se-color-picker-wrap">
                                <input type="text" class="se-field-input" data-path="${path}" value="${escapeHtml(value || '')}" placeholder="#ffffff" />
                                <div class="se-global-colors">
                                    ${renderGlobalColorSwatches(value)}
                                </div>
                            </div>
                        </div>
                    </div>
                `;

            case 'icon':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <div class="se-icon-field">
                            <div class="se-icon-preview">
                                <i class="${value || 'fas fa-question'}"></i>
                            </div>
                            <input type="text" class="se-field-input" data-path="${path}" value="${escapeHtml(value || '')}" placeholder="fas fa-icon-name" onchange="updateIconPreview(this)" />
                        </div>
                    </div>
                `;

            case 'boolean':
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <div class="se-toggle-wrap">
                            <label class="cm-toggle">
                                <input type="checkbox" data-path="${path}" ${value ? 'checked' : ''} />
                                <span class="cm-toggle-slider"></span>
                            </label>
                            <span>${value ? 'Enabled' : 'Disabled'}</span>
                        </div>
                    </div>
                `;

            case 'group':
                let groupHtml = `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <div class="se-group">
                `;
                for (const [subKey, subSchema] of Object.entries(fieldSchema.fields || {})) {
                    groupHtml += renderField(subKey, subSchema, `${path}.${subKey}`);
                }
                groupHtml += '</div></div>';
                return groupHtml;

            case 'repeater':
                return renderRepeaterField(key, label, fieldSchema, path);

            case 'image_gallery':
                return renderImageGalleryField(key, label, value || [], path);

            case 'array':
                // Check if it's an array of image objects
                if (Array.isArray(value) && value.length > 0 && value[0] && (value[0].src || value[0].image)) {
                    return renderImageGalleryField(key, label, value, path);
                }
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <textarea class="se-field-input se-field-textarea" data-path="${path}" data-type="json">${JSON.stringify(value || [], null, 2)}</textarea>
                        <small style="color: #666; font-size: 11px;">Edit as JSON array</small>
                    </div>
                `;

            default:
                return `
                    <div class="se-field-group">
                        <label class="se-field-label">${label}</label>
                        <input type="text" class="se-field-input" data-path="${path}" value="${escapeHtml(String(value || ''))}" />
                    </div>
                `;
        }
    }

    function renderRepeaterField(key, label, fieldSchema, path) {
        const items = fieldSchema.value || [];
        const itemSchema = fieldSchema.itemSchema || {};

        let html = `
            <div class="se-field-group">
                <label class="se-field-label">${label}</label>
                <div class="se-repeater" data-path="${path}">
                    <div class="se-repeater-header">
                        <span>${items.length} item(s)</span>
                    </div>
                    <div class="se-repeater-items">
        `;

        items.forEach((item, index) => {
            const itemTitle = item.title || item.label || item.name || item.text?.substring(0, 30) || `Item ${index + 1}`;
            html += `
                <div class="se-repeater-item" data-index="${index}">
                    <div class="se-repeater-item-header" onclick="toggleRepeaterItem(this)">
                        <span class="se-repeater-item-title">${escapeHtml(itemTitle)}</span>
                        <div class="se-repeater-item-actions">
                            <button type="button" class="se-repeater-item-btn" onclick="event.stopPropagation(); moveRepeaterItem(this, -1)"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="se-repeater-item-btn" onclick="event.stopPropagation(); moveRepeaterItem(this, 1)"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="se-repeater-item-btn delete" onclick="event.stopPropagation(); deleteRepeaterItem(this)"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="se-repeater-item-content">
            `;

            // Render each field in the item
            for (const [fieldKey, fieldValue] of Object.entries(item)) {
                const fieldType = detectFieldType(fieldKey, fieldValue);
                html += renderField(fieldKey, fieldType, `${path}[${index}].${fieldKey}`);
            }

            html += '</div></div>';
        });

        html += `
                    </div>
                    <button type="button" class="se-btn-add-item" onclick="addRepeaterItem('${path}')">
                        <i class="fas fa-plus"></i> Add Item
                    </button>
                </div>
            </div>
        `;

        return html;
    }

    function renderImageGalleryField(key, label, images, path) {
        const imageArray = Array.isArray(images) ? images : [];
        const galleryId = path.replace(/\./g, '_').replace(/\[/g, '_').replace(/\]/g, '');

        let imagesHtml = '';
        imageArray.forEach((img, index) => {
            const imgSrc = typeof img === 'string' ? img : (img.src || img.image || '');
            const imgTitle = typeof img === 'object' ? (img.title || img.name || `Image ${index + 1}`) : `Image ${index + 1}`;

            imagesHtml += `
                <div class="se-gallery-image-item" data-index="${index}">
                    <img src="/${imgSrc}" alt="${escapeHtml(imgTitle)}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Crect width=%22100%22 height=%22100%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2210%22%3ENo Image%3C/text%3E%3C/svg%3E'" />
                    <div class="se-gallery-image-overlay">
                        <button type="button" onclick="editGalleryImage('${galleryId}', ${index})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button type="button" class="delete" onclick="removeGalleryImage('${galleryId}', ${index})" title="Remove"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
        });

        return `
            <div class="se-field-group">
                <label class="se-field-label">${label}</label>
                <div class="se-image-gallery" id="gallery_${galleryId}" data-path="${path}">
                    <div class="se-image-gallery-header">
                        <span class="se-image-gallery-count">${imageArray.length} image(s)</span>
                    </div>
                    <div class="se-image-gallery-grid">
                        ${imagesHtml}
                    </div>
                    <button type="button" class="se-gallery-add-btn" onclick="openGalleryMediaBrowser('${galleryId}')">
                        <i class="fas fa-plus"></i> Add Images
                    </button>
                    <textarea style="display:none;" data-path="${path}" data-type="json" id="gallery_data_${galleryId}">${JSON.stringify(imageArray)}</textarea>
                </div>
            </div>
        `;
    }

    // Gallery Functions
    let currentGalleryId = null;
    let galleryMultiSelect = [];

    function openGalleryMediaBrowser(galleryId) {
        currentGalleryId = galleryId;
        galleryMultiSelect = [];

        const modal = document.getElementById('mediaBrowserModal');
        const grid = document.getElementById('mbImageGrid');
        const footer = modal.querySelector('.mb-modal-footer');

        // Update footer for multi-select
        footer.innerHTML = `
            <div class="mb-multi-select-info" style="display: none;" id="mbMultiSelectInfo">
                <span><span id="mbSelectedCount">0</span> image(s) selected</span>
                <button class="se-btn se-btn-secondary" onclick="clearGallerySelection()" style="padding: 4px 8px; font-size: 12px;">Clear</button>
            </div>
            <button class="se-btn se-btn-secondary" onclick="closeMediaBrowser(); currentGalleryId = null;">Cancel</button>
            <button class="se-btn se-btn-primary" onclick="addSelectedToGallery()" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <i class="fas fa-plus"></i> Add Selected
            </button>
        `;

        modal.classList.add('active');
        grid.innerHTML = '<div class="se-loading"><i class="fas fa-spinner"></i> Loading images...</div>';

        loadMediaImagesForGallery();
    }

    async function loadMediaImagesForGallery() {
        const grid = document.getElementById('mbImageGrid');

        try {
            const response = await fetch('/admin/media/list');
            const data = await response.json();

            let allImages = [];
            if (data.success && data.images) {
                allImages = data.images;
            }

            if (allImages.length === 0) {
                grid.innerHTML = '<p style="text-align: center; color: #666; padding: 40px;">No images found. Upload an image to get started.</p>';
                return;
            }

            grid.innerHTML = allImages.map(img => `
                <div class="mb-item" onclick="toggleGallerySelect(this, '${img}')" style="position: relative;">
                    <img src="/${img}" alt="${img.split('/').pop()}" onerror="this.parentElement.style.display='none'" />
                </div>
            `).join('');
        } catch (e) {
            grid.innerHTML = '<p style="text-align: center; color: #666; padding: 40px;">Failed to load images</p>';
        }
    }

    function toggleGallerySelect(element, imagePath) {
        const index = galleryMultiSelect.indexOf(imagePath);

        if (index > -1) {
            galleryMultiSelect.splice(index, 1);
            element.classList.remove('multi-selected');
        } else {
            galleryMultiSelect.push(imagePath);
            element.classList.add('multi-selected');
        }

        updateMultiSelectInfo();
    }

    function updateMultiSelectInfo() {
        const info = document.getElementById('mbMultiSelectInfo');
        const count = document.getElementById('mbSelectedCount');

        if (galleryMultiSelect.length > 0) {
            info.style.display = 'flex';
            count.textContent = galleryMultiSelect.length;
        } else {
            info.style.display = 'none';
        }
    }

    function clearGallerySelection() {
        galleryMultiSelect = [];
        document.querySelectorAll('.mb-item.multi-selected').forEach(item => {
            item.classList.remove('multi-selected');
        });
        updateMultiSelectInfo();
    }

    function addSelectedToGallery() {
        if (!currentGalleryId || galleryMultiSelect.length === 0) {
            alert('Please select at least one image');
            return;
        }

        const gallery = document.getElementById(`gallery_${currentGalleryId}`);
        const dataInput = document.getElementById(`gallery_data_${currentGalleryId}`);
        const grid = gallery.querySelector('.se-image-gallery-grid');
        const countSpan = gallery.querySelector('.se-image-gallery-count');

        // Get current images
        let currentImages = [];
        try {
            currentImages = JSON.parse(dataInput.value) || [];
        } catch (e) {
            currentImages = [];
        }

        // Add new images
        galleryMultiSelect.forEach(imgPath => {
            currentImages.push({
                src: imgPath,
                title: imgPath.split('/').pop().replace(/\.[^/.]+$/, '')
            });
        });

        // Update hidden data input
        dataInput.value = JSON.stringify(currentImages);

        // Re-render grid
        grid.innerHTML = currentImages.map((img, index) => {
            const imgSrc = typeof img === 'string' ? img : (img.src || img.image || '');
            const imgTitle = typeof img === 'object' ? (img.title || img.name || `Image ${index + 1}`) : `Image ${index + 1}`;

            return `
                <div class="se-gallery-image-item" data-index="${index}">
                    <img src="/${imgSrc}" alt="${escapeHtml(imgTitle)}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Crect width=%22100%22 height=%22100%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2210%22%3ENo Image%3C/text%3E%3C/svg%3E'" />
                    <div class="se-gallery-image-overlay">
                        <button type="button" onclick="editGalleryImage('${currentGalleryId}', ${index})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button type="button" class="delete" onclick="removeGalleryImage('${currentGalleryId}', ${index})" title="Remove"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
        }).join('');

        countSpan.textContent = `${currentImages.length} image(s)`;

        // Close and reset
        closeMediaBrowser();
        currentGalleryId = null;
        galleryMultiSelect = [];

        showSuccess(`${galleryMultiSelect.length || 'Images'} added to gallery`);
    }

    function removeGalleryImage(galleryId, index) {
        if (!confirm('Remove this image from gallery?')) return;

        const gallery = document.getElementById(`gallery_${galleryId}`);
        const dataInput = document.getElementById(`gallery_data_${galleryId}`);
        const grid = gallery.querySelector('.se-image-gallery-grid');
        const countSpan = gallery.querySelector('.se-image-gallery-count');

        let currentImages = [];
        try {
            currentImages = JSON.parse(dataInput.value) || [];
        } catch (e) {
            currentImages = [];
        }

        // Remove image at index
        currentImages.splice(index, 1);

        // Update hidden data input
        dataInput.value = JSON.stringify(currentImages);

        // Re-render grid
        grid.innerHTML = currentImages.map((img, idx) => {
            const imgSrc = typeof img === 'string' ? img : (img.src || img.image || '');
            const imgTitle = typeof img === 'object' ? (img.title || img.name || `Image ${idx + 1}`) : `Image ${idx + 1}`;

            return `
                <div class="se-gallery-image-item" data-index="${idx}">
                    <img src="/${imgSrc}" alt="${escapeHtml(imgTitle)}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Crect width=%22100%22 height=%22100%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2210%22%3ENo Image%3C/text%3E%3C/svg%3E'" />
                    <div class="se-gallery-image-overlay">
                        <button type="button" onclick="editGalleryImage('${galleryId}', ${idx})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button type="button" class="delete" onclick="removeGalleryImage('${galleryId}', ${idx})" title="Remove"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
        }).join('');

        countSpan.textContent = `${currentImages.length} image(s)`;
    }

    function editGalleryImage(galleryId, index) {
        // For now, open media browser to replace the image
        const gallery = document.getElementById(`gallery_${galleryId}`);
        const dataInput = document.getElementById(`gallery_data_${galleryId}`);

        let currentImages = [];
        try {
            currentImages = JSON.parse(dataInput.value) || [];
        } catch (e) {
            return;
        }

        // Store index for replacement
        window.galleryEditIndex = index;
        window.galleryEditId = galleryId;

        // Open single-select media browser
        mediaTargetInput = null;
        selectedMediaImage = null;

        const modal = document.getElementById('mediaBrowserModal');
        const grid = document.getElementById('mbImageGrid');
        const footer = modal.querySelector('.mb-modal-footer');

        // Reset footer for single select mode
        footer.innerHTML = `
            <button class="se-btn se-btn-secondary" onclick="closeMediaBrowser()">Cancel</button>
            <button class="se-btn se-btn-primary" onclick="replaceGalleryImage()">
                <i class="fas fa-check"></i> Replace Image
            </button>
        `;

        modal.classList.add('active');
        grid.innerHTML = '<div class="se-loading"><i class="fas fa-spinner"></i> Loading images...</div>';

        loadMediaImages();
    }

    function replaceGalleryImage() {
        if (!selectedMediaImage || window.galleryEditIndex === undefined) {
            alert('Please select an image');
            return;
        }

        const galleryId = window.galleryEditId;
        const index = window.galleryEditIndex;

        const gallery = document.getElementById(`gallery_${galleryId}`);
        const dataInput = document.getElementById(`gallery_data_${galleryId}`);
        const grid = gallery.querySelector('.se-image-gallery-grid');

        let currentImages = [];
        try {
            currentImages = JSON.parse(dataInput.value) || [];
        } catch (e) {
            currentImages = [];
        }

        // Update the image at index
        if (typeof currentImages[index] === 'object') {
            currentImages[index].src = selectedMediaImage;
        } else {
            currentImages[index] = { src: selectedMediaImage, title: selectedMediaImage.split('/').pop().replace(/\.[^/.]+$/, '') };
        }

        // Update hidden data input
        dataInput.value = JSON.stringify(currentImages);

        // Re-render grid
        grid.innerHTML = currentImages.map((img, idx) => {
            const imgSrc = typeof img === 'string' ? img : (img.src || img.image || '');
            const imgTitle = typeof img === 'object' ? (img.title || img.name || `Image ${idx + 1}`) : `Image ${idx + 1}`;

            return `
                <div class="se-gallery-image-item" data-index="${idx}">
                    <img src="/${imgSrc}" alt="${escapeHtml(imgTitle)}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Crect width=%22100%22 height=%22100%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2210%22%3ENo Image%3C/text%3E%3C/svg%3E'" />
                    <div class="se-gallery-image-overlay">
                        <button type="button" onclick="editGalleryImage('${galleryId}', ${idx})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button type="button" class="delete" onclick="removeGalleryImage('${galleryId}', ${idx})" title="Remove"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
        }).join('');

        // Cleanup and close
        delete window.galleryEditIndex;
        delete window.galleryEditId;
        closeMediaBrowser();
        showSuccess('Image replaced');
    }

    function toggleRepeaterItem(header) {
        const content = header.nextElementSibling;
        content.classList.toggle('show');
    }

    function moveRepeaterItem(btn, direction) {
        const item = btn.closest('.se-repeater-item');
        const items = item.parentElement;
        const index = Array.from(items.children).filter(el => el.classList.contains('se-repeater-item')).indexOf(item);
        const newIndex = index + direction;
        const allItems = items.querySelectorAll('.se-repeater-item');

        if (newIndex >= 0 && newIndex < allItems.length) {
            if (direction === -1) {
                items.insertBefore(item, allItems[newIndex]);
            } else {
                items.insertBefore(item, allItems[newIndex].nextSibling);
            }
        }
    }

    function deleteRepeaterItem(btn) {
        if (confirm('Are you sure you want to delete this item?')) {
            const item = btn.closest('.se-repeater-item');
            item.remove();
        }
    }

    function addRepeaterItem(path) {
        // Get the schema for this repeater from currentSchema
        const pathParts = path.replace('data.', '').split('.');
        let schema = currentSchema;
        for (const part of pathParts) {
            if (schema[part]) {
                schema = schema[part];
            }
        }

        const itemSchema = schema.itemSchema || {};
        const newItem = {};

        // Create empty item based on schema
        for (const [key, fieldInfo] of Object.entries(itemSchema)) {
            switch (fieldInfo.type) {
                case 'text':
                case 'textarea':
                case 'url':
                case 'image':
                case 'icon':
                    newItem[key] = '';
                    break;
                case 'number':
                    newItem[key] = 0;
                    break;
                case 'boolean':
                    newItem[key] = false;
                    break;
                case 'color':
                    newItem[key] = '#ffffff';
                    break;
                default:
                    newItem[key] = '';
            }
        }

        // Find the repeater and add new item
        const repeater = document.querySelector(`.se-repeater[data-path="${path}"]`);
        if (repeater) {
            const itemsContainer = repeater.querySelector('.se-repeater-items');
            const existingItems = itemsContainer.querySelectorAll('.se-repeater-item');
            const newIndex = existingItems.length;

            let itemHtml = `
                <div class="se-repeater-item" data-index="${newIndex}">
                    <div class="se-repeater-item-header" onclick="toggleRepeaterItem(this)">
                        <span class="se-repeater-item-title">New Item</span>
                        <div class="se-repeater-item-actions">
                            <button type="button" class="se-repeater-item-btn" onclick="event.stopPropagation(); moveRepeaterItem(this, -1)"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="se-repeater-item-btn" onclick="event.stopPropagation(); moveRepeaterItem(this, 1)"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="se-repeater-item-btn delete" onclick="event.stopPropagation(); deleteRepeaterItem(this)"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="se-repeater-item-content show">
            `;

            for (const [fieldKey, fieldValue] of Object.entries(newItem)) {
                const fieldType = detectFieldType(fieldKey, fieldValue);
                itemHtml += renderField(fieldKey, fieldType, `${path}[${newIndex}].${fieldKey}`);
            }

            itemHtml += '</div></div>';

            const addBtn = repeater.querySelector('.se-btn-add-item');
            addBtn.insertAdjacentHTML('beforebegin', itemHtml);

            // Update count
            const header = repeater.querySelector('.se-repeater-header span');
            header.textContent = `${newIndex + 1} item(s)`;
        }
    }

    function detectFieldType(key, value) {
        const keyLower = key.toLowerCase();

        if (keyLower.includes('image') || keyLower.includes('img') || keyLower.includes('thumb') ||
            keyLower.includes('avatar') || keyLower.includes('logo') || keyLower.includes('bg') ||
            (typeof value === 'string' && /\.(jpg|jpeg|png|gif|svg|webp)$/i.test(value))) {
            return { type: 'image', value };
        }

        if (keyLower.includes('url') || keyLower.includes('link') || keyLower.includes('href')) {
            return { type: 'url', value };
        }

        if (keyLower.includes('color') || (typeof value === 'string' && /^#[0-9A-Fa-f]{3,8}$/.test(value))) {
            return { type: 'color', value };
        }

        if (keyLower.includes('icon') || (typeof value === 'string' && (value.includes('fa-') || value.includes('fas ')))) {
            return { type: 'icon', value };
        }

        if (typeof value === 'boolean') {
            return { type: 'boolean', value };
        }

        if (typeof value === 'string' && (value.length > 100 || keyLower.includes('description') || keyLower.includes('text') || keyLower.includes('content'))) {
            return { type: 'textarea', value };
        }

        if (typeof value === 'number') {
            return { type: 'number', value };
        }

        return { type: 'text', value };
    }

    async function saveSectionContent() {
        if (!currentPage || !currentSection) return;

        // Collect all field values
        const newData = collectFormData();

        try {
            const response = await fetch('/admin/content-manager/update-section', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    page: currentPage,
                    section: currentSection,
                    content: {
                        visible: currentSectionContent.visible,
                        data: newData
                    }
                })
            });

            const data = await response.json();

            if (data.success) {
                showSuccess('Section content updated successfully!');
                closeSectionEditor();
            } else {
                alert('Failed to save: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to save section content');
        }
    }

    function collectFormData() {
        const data = JSON.parse(JSON.stringify(currentSectionContent.data || {}));

        // Track processed paths to avoid double processing
        const processedPaths = new Set();

        // First, handle image galleries (they store data in hidden JSON textarea)
        document.querySelectorAll('#seModalBody .se-image-gallery').forEach(gallery => {
            const path = gallery.dataset.path?.replace('data.', '');
            if (!path) return;

            processedPaths.add(path);
            const dataInput = gallery.querySelector('textarea[data-type="json"]');
            if (dataInput) {
                try {
                    const galleryData = JSON.parse(dataInput.value);
                    setNestedValue(data, path, galleryData);
                } catch (e) {
                    console.warn('Failed to parse gallery data for', path);
                }
            }
        });

        // Then handle repeater items
        document.querySelectorAll('#seModalBody .se-repeater').forEach(repeater => {
            const path = repeater.dataset.path?.replace('data.', '');
            if (!path) return;

            processedPaths.add(path);

            const items = [];
            repeater.querySelectorAll('.se-repeater-item').forEach((item, newIndex) => {
                const itemData = {};
                item.querySelectorAll('[data-path]').forEach(input => {
                    const inputPath = input.dataset.path;
                    // Extract just the field key from path like "data.items[0].title" -> "title"
                    const pathParts = inputPath.split('.');
                    const fieldKey = pathParts[pathParts.length - 1];

                    let value;
                    if (input.type === 'checkbox') {
                        value = input.checked;
                    } else if (input.type === 'number') {
                        value = parseFloat(input.value) || 0;
                    } else {
                        value = input.value;
                    }

                    itemData[fieldKey] = value;
                });
                if (Object.keys(itemData).length > 0) {
                    items.push(itemData);
                }
            });

            setNestedValue(data, path, items);
        });

        // Then handle regular inputs (skip those inside repeaters and galleries)
        const inputs = document.querySelectorAll('#seModalBody [data-path]');
        inputs.forEach(input => {
            // Skip inputs inside repeaters or image galleries (they're handled above)
            if (input.closest('.se-repeater') || input.closest('.se-image-gallery')) {
                return;
            }

            const path = input.dataset.path;
            if (!path) return;

            const cleanPath = path.replace('data.', '');

            // Skip if this path was already processed (gallery or repeater)
            if (processedPaths.has(cleanPath)) {
                return;
            }

            let value;

            if (input.type === 'checkbox') {
                value = input.checked;
            } else if (input.dataset.type === 'json') {
                try {
                    value = JSON.parse(input.value);
                } catch (e) {
                    value = input.value;
                }
            } else if (input.type === 'number') {
                value = parseFloat(input.value) || 0;
            } else {
                value = input.value;
            }

            setNestedValue(data, cleanPath, value);
        });

        return data;
    }

    function setNestedValue(obj, path, value) {
        if (!obj || !path) return;

        const keys = path.replace(/\[(\d+)\]/g, '.$1').split('.').filter(k => k !== '');
        if (keys.length === 0) return;

        let current = obj;

        for (let i = 0; i < keys.length - 1; i++) {
            const key = keys[i];
            const nextKey = keys[i + 1];

            if (current[key] === undefined || current[key] === null) {
                current[key] = isNaN(parseInt(nextKey)) ? {} : [];
            }

            current = current[key];

            if (current === undefined || current === null) {
                console.warn('setNestedValue: Cannot traverse path', path, 'at key', key);
                return;
            }
        }

        const lastKey = keys[keys.length - 1];
        current[lastKey] = value;
    }

    // =============================================
    // MEDIA BROWSER FUNCTIONS
    // =============================================

    function openMediaBrowser(inputPath) {
        mediaTargetInput = document.querySelector(`[data-path="${inputPath}"]`);
        selectedMediaImage = null;

        const modal = document.getElementById('mediaBrowserModal');
        const grid = document.getElementById('mbImageGrid');
        const footer = modal.querySelector('.mb-modal-footer');

        // Reset footer for single-select mode
        footer.innerHTML = `
            <button class="se-btn se-btn-secondary" onclick="closeMediaBrowser()">Cancel</button>
            <button class="se-btn se-btn-primary" onclick="selectMediaImage()">
                <i class="fas fa-check"></i> Select Image
            </button>
        `;

        modal.classList.add('active');
        grid.innerHTML = '<div class="se-loading"><i class="fas fa-spinner"></i> Loading images...</div>';

        loadMediaImages();
    }

    function closeMediaBrowser() {
        const modal = document.getElementById('mediaBrowserModal');
        modal.classList.remove('active');
        mediaTargetInput = null;
        selectedMediaImage = null;
    }

    async function loadMediaImages() {
        const grid = document.getElementById('mbImageGrid');

        // Load images from common directories
        const imageDirs = [
            'assets/img/home_1',
            'assets/img/home_2',
            'assets/img/home_3',
            'assets/img/others',
            'assets/img/icons',
            'assets/uploads'
        ];

        let allImages = [];

        try {
            const response = await fetch('/admin/media/list');
            const data = await response.json();

            if (data.success && data.images) {
                allImages = data.images;
            }
        } catch (e) {
            // Fallback to some sample images
            allImages = [
                'assets/img/home_1/about_img_1.jpg',
                'assets/img/home_1/about_img_2.jpg',
                'assets/img/home_1/hero_bg_1.jpg',
                'assets/img/others/page_heading_bg.jpg'
            ];
        }

        if (allImages.length === 0) {
            grid.innerHTML = '<p style="text-align: center; color: #666; padding: 40px;">No images found. Upload an image to get started.</p>';
            return;
        }

        grid.innerHTML = allImages.map(img => `
            <div class="mb-item" onclick="selectMedia(this, '${img}')">
                <img src="/${img}" alt="${img.split('/').pop()}" onerror="this.parentElement.style.display='none'" />
            </div>
        `).join('');
    }

    function selectMedia(element, imagePath) {
        document.querySelectorAll('.mb-item').forEach(item => item.classList.remove('selected'));
        element.classList.add('selected');
        selectedMediaImage = imagePath;
    }

    function selectMediaImage() {
        if (selectedMediaImage && mediaTargetInput) {
            mediaTargetInput.value = selectedMediaImage;

            // Update preview if exists
            const fieldGroup = mediaTargetInput.closest('.se-field-group');
            if (fieldGroup) {
                const preview = fieldGroup.querySelector('.se-image-preview img');
                if (preview) {
                    preview.src = '/' + selectedMediaImage;
                }
            }
        }
        closeMediaBrowser();
    }

    async function uploadMediaFile(input) {
        const file = input.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('file', file);

        try {
            const response = await fetch('/admin/media/upload', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                loadMediaImages();
                showSuccess('Image uploaded successfully!');
            } else {
                alert('Upload failed: ' + data.message);
            }
        } catch (error) {
            alert('Upload failed');
        }

        input.value = '';
    }

    // =============================================
    // HELPER FUNCTIONS
    // =============================================

    function renderGlobalColorSwatches(currentValue) {
        const colors = [];

        // Extract colors from globalColors object
        if (globalColors.base) {
            Object.values(globalColors.base).forEach(color => {
                if (color && color.startsWith('#')) colors.push(color);
            });
        }

        if (globalColors.themes) {
            Object.values(globalColors.themes).forEach(theme => {
                if (theme.accent) colors.push(theme.accent);
            });
        }

        // Add some common colors
        const commonColors = ['#b30909', '#3498db', '#2ecc71', '#e74c3c', '#9b59b6', '#f39c12', '#1abc9c', '#34495e', '#ffffff', '#000000'];
        commonColors.forEach(c => {
            if (!colors.includes(c)) colors.push(c);
        });

        return colors.slice(0, 12).map(color => `
            <div class="se-global-color ${color === currentValue ? 'selected' : ''}"
                 style="background-color: ${color};"
                 onclick="selectGlobalColor(this, '${color}')"
                 title="${color}">
            </div>
        `).join('');
    }

    function selectGlobalColor(element, color) {
        const fieldGroup = element.closest('.se-field-group');
        const colorInput = fieldGroup.querySelector('input[type="color"]');
        const textInput = fieldGroup.querySelector('input[type="text"]');

        colorInput.value = color;
        textInput.value = color;

        fieldGroup.querySelectorAll('.se-global-color').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');
    }

    function updateColorInput(colorPicker) {
        const fieldGroup = colorPicker.closest('.se-field-group');
        const textInput = fieldGroup.querySelector('input[type="text"]');
        textInput.value = colorPicker.value;

        fieldGroup.querySelectorAll('.se-global-color').forEach(el => el.classList.remove('selected'));
    }

    function updateIconPreview(input) {
        const fieldGroup = input.closest('.se-field-group');
        const preview = fieldGroup.querySelector('.se-icon-preview i');
        if (preview) {
            preview.className = input.value || 'fas fa-question';
        }
    }

    function formatLabel(key) {
        return key
            .replace(/_/g, ' ')
            .replace(/([A-Z])/g, ' $1')
            .replace(/^./, str => str.toUpperCase())
            .trim();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // =============================================
    // SEARCH AND FILTER
    // =============================================

    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const pageCards = document.querySelectorAll('.cm-page-card');

        pageCards.forEach(card => {
            const pageTitle = card.querySelector('.cm-page-title').textContent.toLowerCase();
            const sections = card.querySelectorAll('.cm-section-item');
            let hasVisibleSection = false;

            sections.forEach(section => {
                const sectionTitle = section.querySelector('.cm-section-details h4').textContent.toLowerCase();
                if (sectionTitle.includes(searchTerm) || pageTitle.includes(searchTerm)) {
                    section.style.display = '';
                    hasVisibleSection = true;
                } else {
                    section.style.display = 'none';
                }
            });

            card.style.display = hasVisibleSection || pageTitle.includes(searchTerm) ? '' : 'none';
        });
    });

    document.querySelectorAll('.cm-filter-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            document.querySelectorAll('.cm-filter-chip').forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            const filterType = this.dataset.filter;
            const pageCards = document.querySelectorAll('.cm-page-card');

            pageCards.forEach(card => {
                if (filterType === 'all' || card.dataset.pageType === filterType) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // Close modals on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSectionEditor();
            closeMediaBrowser();
            closeAddSectionModal();
        }
    });

    // Close modals on overlay click
    document.getElementById('sectionEditorModal').addEventListener('click', function(e) {
        if (e.target === this) closeSectionEditor();
    });

    document.getElementById('mediaBrowserModal').addEventListener('click', function(e) {
        if (e.target === this) closeMediaBrowser();
    });

    document.getElementById('addSectionModal').addEventListener('click', function(e) {
        if (e.target === this) closeAddSectionModal();
    });

    // =============================================
    // ADD SECTION FUNCTIONS
    // =============================================

    let addSectionTargetPage = null;
    let sectionTemplates = [];
    let selectedTemplate = null;

    async function openAddSectionModal(page) {
        addSectionTargetPage = page;
        selectedTemplate = null;

        const modal = document.getElementById('addSectionModal');
        const grid = document.getElementById('asTemplatesGrid');
        const keyGroup = document.getElementById('asSectionKeyGroup');
        const keyInput = document.getElementById('asSectionKeyInput');
        const addBtn = document.getElementById('asAddBtn');

        // Reset state
        keyGroup.classList.remove('show');
        keyInput.value = '';
        addBtn.disabled = true;
        document.getElementById('asSearchInput').value = '';

        modal.classList.add('active');
        grid.innerHTML = '<div class="se-loading"><i class="fas fa-spinner"></i> Loading templates...</div>';

        // Load templates
        try {
            const response = await fetch('/admin/content-manager/section-templates');
            const data = await response.json();

            if (data.success) {
                sectionTemplates = data.templates;
                renderTemplates(sectionTemplates);
                renderCategoryChips(sectionTemplates);
            } else {
                grid.innerHTML = '<div class="as-empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load templates</p></div>';
            }
        } catch (error) {
            console.error('Error:', error);
            grid.innerHTML = '<div class="as-empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load templates</p></div>';
        }
    }

    function closeAddSectionModal() {
        const modal = document.getElementById('addSectionModal');
        modal.classList.remove('active');
        addSectionTargetPage = null;
        selectedTemplate = null;
    }

    function renderTemplates(templates) {
        const grid = document.getElementById('asTemplatesGrid');

        if (templates.length === 0) {
            grid.innerHTML = '<div class="as-empty-state"><i class="fas fa-search"></i><p>No templates found</p></div>';
            return;
        }

        grid.innerHTML = templates.map(t => `
            <div class="as-template-card" data-key="${t.key}" onclick="selectTemplate('${t.key}')">
                <div class="as-template-icon">
                    <i class="${t.icon || 'fas fa-puzzle-piece'}"></i>
                </div>
                <div class="as-template-category">${t.category}</div>
                <div class="as-template-name">${t.name}</div>
                <div class="as-template-desc">${t.description}</div>
            </div>
        `).join('');
    }

    function renderCategoryChips(templates) {
        const container = document.getElementById('asCategoryChips');
        const categories = [...new Set(templates.map(t => t.category))].sort();

        let html = '<span class="as-category-chip active" data-category="all">All</span>';
        categories.forEach(cat => {
            html += `<span class="as-category-chip" data-category="${cat}">${cat}</span>`;
        });

        container.innerHTML = html;

        // Add click handlers
        container.querySelectorAll('.as-category-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                container.querySelectorAll('.as-category-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                filterTemplates();
            });
        });
    }

    function selectTemplate(key) {
        selectedTemplate = sectionTemplates.find(t => t.key === key);

        // Update UI
        document.querySelectorAll('.as-template-card').forEach(card => {
            card.classList.remove('selected');
            if (card.dataset.key === key) {
                card.classList.add('selected');
            }
        });

        // Show section key input
        const keyGroup = document.getElementById('asSectionKeyGroup');
        const keyInput = document.getElementById('asSectionKeyInput');

        keyGroup.classList.add('show');
        keyInput.value = key + '_' + Date.now().toString(36);
        keyInput.focus();
        keyInput.select();

        updateAddButtonState();
    }

    function filterTemplates() {
        const searchTerm = document.getElementById('asSearchInput').value.toLowerCase();
        const activeCategory = document.querySelector('.as-category-chip.active')?.dataset.category || 'all';

        let filtered = sectionTemplates;

        // Filter by category
        if (activeCategory !== 'all') {
            filtered = filtered.filter(t => t.category === activeCategory);
        }

        // Filter by search
        if (searchTerm) {
            filtered = filtered.filter(t =>
                t.name.toLowerCase().includes(searchTerm) ||
                t.description.toLowerCase().includes(searchTerm) ||
                t.category.toLowerCase().includes(searchTerm)
            );
        }

        renderTemplates(filtered);

        // Re-select if template still visible
        if (selectedTemplate) {
            const card = document.querySelector(`.as-template-card[data-key="${selectedTemplate.key}"]`);
            if (card) card.classList.add('selected');
        }
    }

    // Search input handler
    document.getElementById('asSearchInput').addEventListener('input', filterTemplates);

    // Section key input handler
    document.getElementById('asSectionKeyInput').addEventListener('input', function() {
        // Convert to lowercase and replace invalid chars
        this.value = this.value.toLowerCase().replace(/[^a-z0-9_]/g, '_').replace(/__+/g, '_');
        updateAddButtonState();
    });

    function updateAddButtonState() {
        const addBtn = document.getElementById('asAddBtn');
        const keyInput = document.getElementById('asSectionKeyInput');

        addBtn.disabled = !selectedTemplate || !keyInput.value || keyInput.value.length < 3;
    }

    async function addNewSection() {
        if (!selectedTemplate || !addSectionTargetPage) return;

        const keyInput = document.getElementById('asSectionKeyInput');
        const sectionKey = keyInput.value.trim();

        if (!sectionKey || sectionKey.length < 3) {
            alert('Please enter a valid section key (at least 3 characters)');
            return;
        }

        const addBtn = document.getElementById('asAddBtn');
        addBtn.disabled = true;
        addBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';

        try {
            const response = await fetch('/admin/content-manager/add-section', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    page: addSectionTargetPage,
                    template: selectedTemplate.key,
                    section_key: sectionKey
                })
            });

            const data = await response.json();

            if (data.success) {
                showSuccess('Section added successfully! Reloading...');
                closeAddSectionModal();
                // Reload page to show new section
                setTimeout(() => window.location.reload(), 1000);
            } else {
                alert('Failed to add section: ' + data.message);
                addBtn.disabled = false;
                addBtn.innerHTML = '<i class="fas fa-plus"></i> Add Section';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to add section');
            addBtn.disabled = false;
            addBtn.innerHTML = '<i class="fas fa-plus"></i> Add Section';
        }
    }

    // =============================================
    // DELETE SECTION FUNCTIONS
    // =============================================

    async function deleteSection(page, section) {
        const sectionName = formatLabel(section);

        if (!confirm(`Are you sure you want to delete the "${sectionName}" section?\n\nThis action cannot be undone.`)) {
            return;
        }

        try {
            const response = await fetch('/admin/content-manager/delete-section', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ page, section })
            });

            const data = await response.json();

            if (data.success) {
                showSuccess('Section deleted successfully!');
                // Remove section from DOM
                const pageCard = document.querySelector(`.cm-page-card[data-page="${page}"]`);
                if (pageCard) {
                    const sectionItem = pageCard.querySelector(`.cm-section-item[data-section="${section}"]`);
                    if (sectionItem) {
                        sectionItem.remove();
                    }
                    // Update section count
                    updateVisibleCount(page);
                    const statItem = pageCard.querySelector('.cm-stat-item span');
                    if (statItem) {
                        const currentCount = parseInt(statItem.textContent) || 0;
                        statItem.textContent = `${Math.max(0, currentCount - 1)} Sections`;
                    }
                }
            } else {
                alert('Failed to delete section: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to delete section');
        }
    }

    // =============================================
    // DRAG & DROP SORTING
    // =============================================

    // Track which cards have been initialized
    const initializedSortables = new Set();

    // Initialize Sortable for a specific card
    function initSortableForCard(card) {
        const container = card.querySelector('.cm-sections-sortable');
        if (!container || initializedSortables.has(container)) return;

        initializedSortables.add(container);

        new Sortable(container, {
            handle: '.cm-drag-handle',
            animation: 200,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            filter: '.cm-reorder-info, .cm-add-section-btn',
            preventOnFilter: false,
            onEnd: function(evt) {
                if (evt.oldIndex === evt.newIndex) return;

                const page = container.dataset.page;
                const items = container.querySelectorAll('.cm-section-item[data-section]');
                const newOrder = [];

                items.forEach(item => {
                    const sectionKey = item.dataset.section;
                    if (sectionKey) {
                        newOrder.push(sectionKey);
                    }
                });

                // Save new order
                saveSectionOrder(page, newOrder);
            }
        });
    }

    // Initialize sortables for any already expanded cards on page load
    document.querySelectorAll('.cm-page-card.expanded').forEach(card => {
        initSortableForCard(card);
    });

    async function saveSectionOrder(page, order) {
        try {
            const response = await fetch('/admin/content-manager/reorder-sections', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ page, order })
            });

            const data = await response.json();

            if (data.success) {
                showSuccess('Section order updated');
            } else {
                console.error('Failed to save order:', data.message);
                // Could reload to restore order, but for now just log
            }
        } catch (error) {
            console.error('Error saving order:', error);
        }
    }
</script>
@endsection
