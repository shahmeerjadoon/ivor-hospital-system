<?php
require_once __DIR__ . '/db.php';

$pno = isset($_GET['pno']) ? (int)$_GET['pno'] : 0;
$pat = null;
$mh  = [];
$err = '';

if ($pno > 0) {
    try {
        $st = $pdo->prepare("
            SELECT p.PNo, p.Patient_Name, p.DOB, p.WName, p.BNo, p.CUNo,
                   d.Doctor_Name AS PrimaryDoc, d.DNo AS PrimaryDNo
            FROM PATIENT p
            LEFT JOIN DOCTOR d ON d.DNo = p.DNo
            WHERE p.PNo = :p
        ");
        $st->execute([':p' => $pno]);
        $pat = $st->fetch();

        if ($pat) {
            $st2 = $pdo->prepare("
                SELECT mh.StartDate, mh.EndDate,
                       c.CCode, c.Description AS Complaint,
                       t.TCode, t.Description AS Treatment,
                       d.DNo, d.Doctor_Name, d.Position
                FROM MedicalHistory mh
                JOIN COMPLAINT c ON c.CCode = mh.CCode
                JOIN TREATMENT t ON t.TCode = mh.TCode
                JOIN DOCTOR    d ON d.DNo   = mh.DNo_Oversees
                WHERE mh.PNo = :p
                ORDER BY mh.StartDate DESC
            ");
            $st2->execute([':p' => $pno]);
            $mh = $st2->fetchAll();
        } else {
            $err = "No patient found with No. $pno";
        }
    } catch (PDOException $e) {
        $err = 'Query error: ' . $e->getMessage();
    }
}

function fmtDate(?string $d): string {
    if (!$d) return '&mdash;';
    $t = strtotime($d);
    return $t ? date('d M Y', $t) : htmlspecialchars($d);
}

function age(?string $dob): string {
    if (!$dob) return '-';
    $t = strtotime($dob);
    if (!$t) return '-';
    return (string)((int)((time() - $t) / 31557600)) . ' yrs';
}

$ttl = 'Patient Record';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <span class="hero-tag">Manual Record &middot; Patient Lookup</span>
    <h1><span class="grad">Patient</span> Medical History</h1>
    <p>Enter a patient number to retrieve demographics and the full medical history &mdash; complaints, treatments, attending doctor and admission/discharge dates.</p>
</section>

<form class="form-card" method="get" action="patient_record.php">
    <div class="form-row">
        <div class="field field-fixed">
            <label for="pno">Patient No.</label>
            <input id="pno" name="pno" type="number" min="1" placeholder="e.g. 7"
                   value="<?= $pno > 0 ? (int)$pno : '' ?>" required autofocus>
        </div>
        <div class="field" style="flex:1;min-width:200px">
            <label>&nbsp;</label>
            <button class="btn btn-primary btn-submit" type="submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Fetch Record
            </button>
        </div>
    </div>
</form>

<?php if ($err): ?>
    <div class="alert err">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<?php if ($pat): $pn = (int)$pat['PNo']; $ini = strtoupper(substr($pat['Patient_Name'], 0, 2)); ?>
    <div class="form-card">
        <div class="profile-head">
            <div class="profile-av"><?= htmlspecialchars($ini) ?></div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($pat['Patient_Name']) ?></h2>
                <p>
                    <span class="kbd">P-<?= str_pad((string)$pn, 4, '0', STR_PAD_LEFT) ?></span>
                    <span class="dot-sep"></span>
                    <?= htmlspecialchars($pat['WName']) ?> &middot; Bed <?= (int)$pat['BNo'] ?>
                    <?php if (!empty($pat['CUNo'])): ?>
                        <span class="dot-sep"></span>
                        <?= htmlspecialchars($pat['CUNo']) ?>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label>Date of Birth</label>
                <b><?= fmtDate($pat['DOB']) ?></b>
                <span class="sub"><?= age($pat['DOB']) ?></span>
            </div>
            <div class="info-item">
                <label>Ward</label>
                <b><?= htmlspecialchars($pat['WName']) ?></b>
            </div>
            <div class="info-item">
                <label>Bed No.</label>
                <b><?= (int)$pat['BNo'] ?></b>
            </div>
            <div class="info-item">
                <label>Care Unit</label>
                <b><?= !empty($pat['CUNo']) ? htmlspecialchars($pat['CUNo']) : '&mdash;' ?></b>
            </div>
            <div class="info-item">
                <label>Primary Doctor</label>
                <b><?= !empty($pat['PrimaryDoc']) ? htmlspecialchars($pat['PrimaryDoc']) : '&mdash;' ?></b>
                <?php if (!empty($pat['PrimaryDNo'])): ?>
                    <span class="sub">DNo <?= (int)$pat['PrimaryDNo'] ?></span>
                <?php endif; ?>
            </div>
            <div class="info-item">
                <label>History Entries</label>
                <b><?= count($mh) ?></b>
                <span class="sub">records on file</span>
            </div>
        </div>
    </div>

    <div class="tbl-wrap">
        <div class="section-head">
            <div>
                <h2>Medical history</h2>
                <p>Complaints, treatments and supervising doctors</p>
            </div>
        </div>

        <?php if (!empty($mh)): ?>
            <div class="tbl-scroll">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Start</th>
                        <th>End</th>
                        <th>Complaint</th>
                        <th>Treatment</th>
                        <th>Attending Doctor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mh as $r): ?>
                        <tr>
                            <td><?= fmtDate($r['StartDate']) ?></td>
                            <td><?= fmtDate($r['EndDate']) ?></td>
                            <td>
                                <b><?= htmlspecialchars($r['Complaint']) ?></b>
                                <span style="display:block;font-size:11px;color:var(--text-3);margin-top:2px">Code C-<?= (int)$r['CCode'] ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($r['Treatment']) ?>
                                <span style="display:block;font-size:11px;color:var(--text-3);margin-top:2px">Code T-<?= (int)$r['TCode'] ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($r['Doctor_Name']) ?>
                                <span style="display:block;font-size:11px;color:var(--text-3);margin-top:2px"><?= htmlspecialchars($r['Position']) ?></span>
                            </td>
                            <td>
                                <?php if (empty($r['EndDate'])): ?>
                                    <span class="badge warn">Active</span>
                                <?php else: ?>
                                    <span class="badge good">Closed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <h3>No medical history</h3>
                <p>This patient has no entries in <code>MedicalHistory</code> yet.</p>
            </div>
        <?php endif; ?>
    </div>
<?php elseif ($pno === 0 && !$err): ?>
    <div class="alert info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        Try patient numbers <span class="kbd">1</span>&ndash;<span class="kbd">35</span> from the seed data.
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
