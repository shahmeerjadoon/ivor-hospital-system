<?php
require_once __DIR__ . '/db.php';
$ttl = 'Forms';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <span class="hero-tag">Module &middot; Manual Records</span>
    <h1><span class="grad">Forms</span> &amp; Lookups</h1>
    <p>Pull up structured records from the hospital database. Each form joins the relevant tables from the schema and renders the result with full context.</p>
</section>

<div class="qa-grid">
    <a class="qa-card c-forms" href="data_entry.php">
        <div class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
        <h3>Data Entry (Insert)</h3>
        <p>Create new doctors, nurses, patients, complaints, treatments and medical-history records through validated insert forms.</p>
        <span class="qa-arrow">
            Open form
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </span>
    </a>

    <a class="qa-card c-forms" href="patient_record.php">
        <div class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
        <h3>Patient Record</h3>
        <p>Look up a patient by number and review their full medical history &mdash; complaints, treatments, attending doctor and dates.</p>
        <span class="qa-arrow">
            Open form
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </span>
    </a>

    <a class="qa-card c-reports" href="ward_record.php">
        <div class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
        <h3>Ward Record</h3>
        <p>Pick a ward and inspect its specialty, sisters, nurses and the full roster of admitted patients with their consultant.</p>
        <span class="qa-arrow">
            Open form
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </span>
    </a>

    <a class="qa-card c-forms" href="consultant_record.php">
        <div class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.29 1.51 4.04 3 5.5l7 7Z"/></svg></div>
        <h3>Consultant Record</h3>
        <p>Find a doctor by staff number to view their profile, prior experience and performance grade history.</p>
        <span class="qa-arrow">
            Open form
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </span>
    </a>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
