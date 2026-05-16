<?php
require_once __DIR__ . '/db.php';

$r   = isset($_GET['r'])    ? max(1, min(12, (int)$_GET['r'])) : 1;
$dno = isset($_GET['dno'])  ? (int)$_GET['dno']  : 0;
$pno = isset($_GET['pno'])  ? (int)$_GET['pno']  : 0;
$cc  = isset($_GET['cc'])   ? (int)$_GET['cc']   : 0;
$frm = isset($_GET['from']) ? trim((string)$_GET['from']) : '';
$to  = isset($_GET['to'])   ? trim((string)$_GET['to'])   : '';

function fmtDate(?string $d): string {
    if (!$d) return '&mdash;';
    $t = strtotime($d);
    return $t ? date('d M Y', $t) : htmlspecialchars($d);
}

function ini2(string $s): string {
    $b = preg_replace('/^(Dr\.?|Nurse|Mr\.?|Ms\.?|Mrs\.?)\s+/i', '', $s);
    $p = preg_split('/\s+/', trim($b));
    $a = isset($p[0][0]) ? $p[0][0] : '';
    $bb = isset($p[1][0]) ? $p[1][0] : '';
    return strtoupper($a . $bb);
}

function gradeBadge(string $g): string {
    $g = trim($g);
    if (str_starts_with($g, 'A')) return 'good';
    if (str_starts_with($g, 'B')) return '';
    if (str_starts_with($g, 'C')) return 'warn';
    return 'bad';
}

$reps = [
    1  => ['Consultant teams',         'Consultants and the doctors reporting to them via ConsultantDNo.'],
    2  => ['Wards & nursing',          'Each ward with its sisters, care units and the staff nurse incharge.'],
    3  => ['Patient treatments',       'All patients with their complaints, treatments and treatment dates.'],
    4  => ['Junior housemen',          'Junior doctors, the patients they consult, and the staff nurse incharge of that patient\'s care unit.'],
    5  => ['Unique specialties',       'Consultants whose specialty is held by no other consultant.'],
    6  => ['Treatment & experience',   'Each complaint and treatment alongside the prescribing doctor\'s experience history.'],
    7  => ['Multi-complaint patients', 'Patients who have more than one complaint and the treatments given.'],
    8  => ['By treatment > complaint', 'Patients grouped by treatment within complaint.'],
    9  => ['Doctor performance',       'Performance grade history for a chosen doctor (dynamic).'],
    10 => ['Patient details',          'Full medical details for a chosen patient (dynamic).'],
    11 => ['Treatments by date',       'Treatments for a complaint between two dates, ordered by treatment (dynamic).'],
    12 => ['Staff positions',          'Distinct positions across staff with their headcounts.'],
];

$ttl = 'Reports';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <span class="hero-tag">12 analytical queries &middot; live SQL Server</span>
    <h1><span class="grad">Reports</span> &amp; Analytics</h1>
    <p>Pre-built queries against the IvorPaineHospital schema. Switch tabs to run a different query &mdash; results stream straight from <code>SELECT</code>s with proper joins.</p>
</section>

<div class="tabs">
    <?php foreach ($reps as $i => $rp): ?>
        <a class="tab <?= $r === $i ? 'active' : '' ?>" href="?r=<?= $i ?>">
            <span class="tab-num"><?= $i ?></span>
            <span><?= htmlspecialchars($rp[0]) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="report-card">
    <div class="report-head">
        <div>
            <h2><span class="tab-num"><?= $r ?></span><?= htmlspecialchars($reps[$r][0]) ?></h2>
            <p><?= htmlspecialchars($reps[$r][1]) ?></p>
        </div>
    </div>

<?php
try {

if ($r === 1):
    $sql = "
        SELECT c.DNo AS ConDNo, c.Doctor_Name AS Consultant, c.Position AS ConPos, c.DOJ AS ConDOJ,
               d.DNo AS JrDNo, d.Doctor_Name AS Junior, d.Position AS JrPos, d.DOJ AS JrDOJ
        FROM DOCTOR c
        LEFT JOIN DOCTOR d ON d.ConsultantDNo = c.DNo
        WHERE c.ConsultantDNo IS NULL
        ORDER BY c.Doctor_Name, d.Doctor_Name
    ";
    $rows = $pdo->query($sql)->fetchAll();
    $cn = count(array_unique(array_column($rows, 'ConDNo')));
    $jn = count(array_filter($rows, fn($x) => !empty($x['JrDNo'])));
    ?>
    <div class="metric-row">
        <span class="metric">Consultants <b><?= $cn ?></b></span>
        <span class="metric">Juniors <b><?= $jn ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Consultant</th><th>Joined</th><th>Junior Doctor</th><th>Position</th><th>Joined</th></tr></thead>
        <tbody>
        <?php $prev = -1; foreach ($rows as $row): if ((int)$row['ConDNo'] !== $prev): $prev = (int)$row['ConDNo']; ?>
            <tr class="grp">
                <td colspan="5">
                    <span class="kbd">D-<?= str_pad((string)$prev, 4, '0', STR_PAD_LEFT) ?></span>
                    &nbsp;<?= htmlspecialchars($row['Consultant']) ?> &middot;
                    <span style="color:var(--text-2);font-weight:500"><?= htmlspecialchars($row['ConPos']) ?></span>
                </td>
            </tr>
        <?php endif; if (!empty($row['JrDNo'])): ?>
            <tr>
                <td class="dim">&mdash;</td>
                <td class="dim">&mdash;</td>
                <td>
                    <a href="consultant_record.php?dno=<?= (int)$row['JrDNo'] ?>" style="color:var(--text);text-decoration:none">
                        <b><?= htmlspecialchars($row['Junior']) ?></b>
                    </a>
                    <span class="dim" style="display:block;font-size:11px;margin-top:2px">D-<?= str_pad((string)(int)$row['JrDNo'], 4, '0', STR_PAD_LEFT) ?></span>
                </td>
                <td><span class="badge"><?= htmlspecialchars($row['JrPos']) ?></span></td>
                <td><?= fmtDate($row['JrDOJ']) ?></td>
            </tr>
        <?php else: ?>
            <tr><td colspan="5" class="dim" style="font-style:italic;padding-left:20px">No juniors reporting to this consultant.</td></tr>
        <?php endif; endforeach; ?>
        </tbody>
    </table>
    </div>

<?php elseif ($r === 2):
    $sql = "
        SELECT w.WName, w.SName,
               ISNULL((SELECT STRING_AGG(n.NName, ', ')
                       FROM NURSE n JOIN DAY_SISTER ds ON ds.NID = n.NID
                       WHERE n.WName = w.WName), '-') AS DaySisters,
               ISNULL((SELECT STRING_AGG(n.NName, ', ')
                       FROM NURSE n JOIN NIGHT_SISTER ns ON ns.NID = n.NID
                       WHERE n.WName = w.WName), '-') AS NightSisters,
               ISNULL((SELECT STRING_AGG(cu.CUNo + ' [' + ISNULL(sn.NName, '-') + ']', '; ')
                       FROM CARE_UNIT cu
                       LEFT JOIN NURSE sn ON sn.NID = cu.NID_Incharge
                       WHERE cu.WName = w.WName), '-') AS CareUnits
        FROM WARD w
        ORDER BY w.WName
    ";
    $rows = $pdo->query($sql)->fetchAll();
    ?>
    <div class="metric-row">
        <span class="metric">Wards <b><?= count($rows) ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Ward</th><th>Specialty</th><th>Day Sisters</th><th>Night Sisters</th><th>Care Units &middot; Incharge</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><b><?= htmlspecialchars($row['WName']) ?></b></td>
                <td><span class="badge"><?= htmlspecialchars($row['SName']) ?></span></td>
                <td><?= htmlspecialchars($row['DaySisters']) ?></td>
                <td><?= htmlspecialchars($row['NightSisters']) ?></td>
                <td style="font-size:12px"><?= htmlspecialchars($row['CareUnits']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

<?php elseif ($r === 3):
    $sql = "
        SELECT p.PNo, p.Patient_Name,
               c.Description AS Complaint,
               t.Description AS Treatment,
               mh.StartDate, mh.EndDate
        FROM PATIENT p
        JOIN MedicalHistory mh ON mh.PNo = p.PNo
        JOIN COMPLAINT c ON c.CCode = mh.CCode
        JOIN TREATMENT t ON t.TCode = mh.TCode
        ORDER BY p.PNo, mh.StartDate
    ";
    $rows = $pdo->query($sql)->fetchAll();
    ?>
    <div class="metric-row">
        <span class="metric">Treatment records <b><?= count($rows) ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Patient No.</th><th>Patient</th><th>Complaint</th><th>Treatment</th><th>Started</th><th>Ended</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): $pn = (int)$row['PNo']; ?>
            <tr>
                <td><span class="kbd">P-<?= str_pad((string)$pn, 4, '0', STR_PAD_LEFT) ?></span></td>
                <td>
                    <a href="patient_record.php?pno=<?= $pn ?>" style="color:var(--text);font-weight:600;text-decoration:none">
                        <?= htmlspecialchars($row['Patient_Name']) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($row['Complaint']) ?></td>
                <td><?= htmlspecialchars($row['Treatment']) ?></td>
                <td><?= fmtDate($row['StartDate']) ?></td>
                <td>
                    <?php if (empty($row['EndDate'])): ?>
                        <span class="badge warn">Ongoing</span>
                    <?php else: ?>
                        <?= fmtDate($row['EndDate']) ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

<?php elseif ($r === 4):
    $sql = "
        SELECT d.DNo AS JrDNo, d.Doctor_Name AS Junior, d.Position AS JrPos,
               cd.Doctor_Name AS Consultant,
               p.PNo, p.Patient_Name, p.WName, p.CUNo,
               sn.NID AS InchargeNID, n.NName AS InchargeNurse
        FROM DOCTOR d
        JOIN PATIENT_DOCTOR pd ON pd.DNo = d.DNo
        JOIN PATIENT p         ON p.PNo  = pd.PNo
        LEFT JOIN DOCTOR cd    ON cd.DNo = d.ConsultantDNo
        LEFT JOIN CARE_UNIT cu ON cu.CUNo = p.CUNo
        LEFT JOIN STAFF_NURSE sn ON sn.NID = cu.NID_Incharge
        LEFT JOIN NURSE n      ON n.NID = sn.NID
        WHERE d.ConsultantDNo IS NOT NULL
        ORDER BY d.Doctor_Name, p.PNo
    ";
    $rows = $pdo->query($sql)->fetchAll();
    ?>
    <div class="metric-row">
        <span class="metric">Junior assignments <b><?= count($rows) ?></b></span>
        <span class="metric">Distinct juniors <b><?= count(array_unique(array_column($rows, 'JrDNo'))) ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Junior Doctor</th><th>Reports To</th><th>Patient</th><th>Ward</th><th>Care Unit</th><th>Incharge Nurse</th></tr></thead>
        <tbody>
        <?php $prev = -1; foreach ($rows as $row): if ((int)$row['JrDNo'] !== $prev): $prev = (int)$row['JrDNo']; ?>
            <tr class="grp">
                <td colspan="6">
                    <span class="kbd">D-<?= str_pad((string)$prev, 4, '0', STR_PAD_LEFT) ?></span>
                    &nbsp;<?= htmlspecialchars($row['Junior']) ?> &middot;
                    <span style="color:var(--text-2);font-weight:500"><?= htmlspecialchars($row['JrPos']) ?></span>
                    <?php if (!empty($row['Consultant'])): ?>
                        &nbsp; &mdash; reports to <span style="color:var(--acc-1)"><?= htmlspecialchars($row['Consultant']) ?></span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endif; ?>
            <tr>
                <td class="dim">&mdash;</td>
                <td class="dim">&mdash;</td>
                <td>
                    <a href="patient_record.php?pno=<?= (int)$row['PNo'] ?>" style="color:var(--text);text-decoration:none">
                        <b><?= htmlspecialchars($row['Patient_Name']) ?></b>
                    </a>
                    <span class="dim" style="display:block;font-size:11px;margin-top:2px">P-<?= str_pad((string)(int)$row['PNo'], 4, '0', STR_PAD_LEFT) ?></span>
                </td>
                <td><?= htmlspecialchars($row['WName']) ?></td>
                <td><?= !empty($row['CUNo']) ? '<span class="kbd">' . htmlspecialchars($row['CUNo']) . '</span>' : '<span class="dim">&mdash;</span>' ?></td>
                <td>
                    <?php if (!empty($row['InchargeNurse'])): ?>
                        <?= htmlspecialchars($row['InchargeNurse']) ?>
                        <span class="dim" style="display:block;font-size:11px;margin-top:2px">N-<?= str_pad((string)(int)$row['InchargeNID'], 3, '0', STR_PAD_LEFT) ?></span>
                    <?php else: ?>
                        <span class="dim">&mdash;</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

<?php elseif ($r === 5):
    $sql = "
        SELECT da.DNo, d.Doctor_Name, d.Position, da.Specialty, da.DCon
        FROM DOC_ASSIGNED da
        JOIN DOCTOR d ON d.DNo = da.DNo
        WHERE d.ConsultantDNo IS NULL
          AND da.Specialty IN (
              SELECT da2.Specialty
              FROM DOC_ASSIGNED da2
              JOIN DOCTOR d2 ON d2.DNo = da2.DNo
              WHERE d2.ConsultantDNo IS NULL
              GROUP BY da2.Specialty
              HAVING COUNT(*) = 1
          )
        ORDER BY da.Specialty
    ";
    $rows = $pdo->query($sql)->fetchAll();
    ?>
    <div class="metric-row">
        <span class="metric">Unique-specialty consultants <b><?= count($rows) ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Consultant</th><th>Position</th><th>Specialty</th><th>Assignment</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td>
                    <a href="consultant_record.php?dno=<?= (int)$row['DNo'] ?>" style="color:var(--text);text-decoration:none">
                        <b><?= htmlspecialchars($row['Doctor_Name']) ?></b>
                    </a>
                    <span class="dim" style="display:block;font-size:11px;margin-top:2px">D-<?= str_pad((string)(int)$row['DNo'], 4, '0', STR_PAD_LEFT) ?></span>
                </td>
                <td><?= htmlspecialchars($row['Position']) ?></td>
                <td><span class="badge good"><?= htmlspecialchars($row['Specialty']) ?></span></td>
                <td><?= !empty($row['DCon']) ? htmlspecialchars($row['DCon']) : '<span class="dim">&mdash;</span>' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

<?php elseif ($r === 6):
    $sql = "
        SELECT mh.PNo, p.Patient_Name,
               c.Description AS Complaint,
               t.Description AS Treatment,
               d.DNo, d.Doctor_Name, d.Position AS CurPos,
               pe.Position AS ExpPos, pe.Establishment, pe.FromDate, pe.ToDate
        FROM MedicalHistory mh
        JOIN PATIENT p   ON p.PNo  = mh.PNo
        JOIN COMPLAINT c ON c.CCode = mh.CCode
        JOIN TREATMENT t ON t.TCode = mh.TCode
        JOIN DOCTOR    d ON d.DNo  = mh.DNo_Oversees
        LEFT JOIN PExperience pe ON pe.DNo = d.DNo
        ORDER BY d.Doctor_Name, mh.StartDate, pe.FromDate
    ";
    $rows = $pdo->query($sql)->fetchAll();
    ?>
    <div class="metric-row">
        <span class="metric">Joined records <b><?= count($rows) ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Doctor</th><th>Patient</th><th>Complaint</th><th>Treatment</th><th>Prior Position</th><th>Establishment</th><th>Tenure</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td>
                    <b><?= htmlspecialchars($row['Doctor_Name']) ?></b>
                    <span class="dim" style="display:block;font-size:11px;margin-top:2px"><?= htmlspecialchars($row['CurPos']) ?></span>
                </td>
                <td><?= htmlspecialchars($row['Patient_Name']) ?></td>
                <td><?= htmlspecialchars($row['Complaint']) ?></td>
                <td><?= htmlspecialchars($row['Treatment']) ?></td>
                <td><?= !empty($row['ExpPos']) ? htmlspecialchars($row['ExpPos']) : '<span class="dim">&mdash;</span>' ?></td>
                <td><?= !empty($row['Establishment']) ? htmlspecialchars($row['Establishment']) : '<span class="dim">&mdash;</span>' ?></td>
                <td>
                    <?php if (!empty($row['FromDate'])): ?>
                        <span class="kbd"><?= fmtDate($row['FromDate']) ?> &rarr; <?= fmtDate($row['ToDate']) ?></span>
                    <?php else: ?>
                        <span class="dim">&mdash;</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

<?php elseif ($r === 7):
    $sql = "
        SELECT p.PNo, p.Patient_Name,
               c.CCode, c.Description AS Complaint,
               t.Description AS Treatment,
               mh.StartDate
        FROM PATIENT p
        JOIN MedicalHistory mh ON mh.PNo = p.PNo
        JOIN COMPLAINT c ON c.CCode = mh.CCode
        JOIN TREATMENT t ON t.TCode = mh.TCode
        WHERE p.PNo IN (
            SELECT PNo FROM MedicalHistory
            GROUP BY PNo HAVING COUNT(DISTINCT CCode) > 1
        )
        ORDER BY p.PNo, mh.StartDate
    ";
    $rows = $pdo->query($sql)->fetchAll();
    $patCnt = count(array_unique(array_column($rows, 'PNo')));
    ?>
    <div class="metric-row">
        <span class="metric">Patients <b><?= $patCnt ?></b></span>
        <span class="metric">Total records <b><?= count($rows) ?></b></span>
    </div>
    <?php if (!empty($rows)): ?>
        <div class="tbl-scroll">
        <table class="tbl">
            <thead><tr><th>Patient</th><th>Complaint</th><th>Treatment</th><th>Date</th></tr></thead>
            <tbody>
            <?php $prev = -1; foreach ($rows as $row): $pn = (int)$row['PNo']; if ($pn !== $prev): $prev = $pn; ?>
                <tr class="grp">
                    <td colspan="4">
                        <span class="kbd">P-<?= str_pad((string)$pn, 4, '0', STR_PAD_LEFT) ?></span>
                        &nbsp;<?= htmlspecialchars($row['Patient_Name']) ?>
                    </td>
                </tr>
            <?php endif; ?>
                <tr>
                    <td class="dim">&mdash;</td>
                    <td><?= htmlspecialchars($row['Complaint']) ?></td>
                    <td><?= htmlspecialchars($row['Treatment']) ?></td>
                    <td><?= fmtDate($row['StartDate']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php else: ?>
        <div class="empty">
            <h3>No patients with multiple complaints</h3>
            <p>The current dataset has each patient logged with a single complaint in <code>MedicalHistory</code>.</p>
        </div>
    <?php endif; ?>

<?php elseif ($r === 8):
    $sql = "
        SELECT c.CCode, c.Description AS Complaint,
               t.TCode, t.Description AS Treatment,
               p.PNo, p.Patient_Name, mh.StartDate
        FROM MedicalHistory mh
        JOIN COMPLAINT c ON c.CCode = mh.CCode
        JOIN TREATMENT t ON t.TCode = mh.TCode
        JOIN PATIENT   p ON p.PNo   = mh.PNo
        ORDER BY c.Description, t.Description, p.Patient_Name
    ";
    $rows = $pdo->query($sql)->fetchAll();
    ?>
    <div class="metric-row">
        <span class="metric">Complaints <b><?= count(array_unique(array_column($rows, 'CCode'))) ?></b></span>
        <span class="metric">Treatments <b><?= count(array_unique(array_column($rows, 'TCode'))) ?></b></span>
        <span class="metric">Patient entries <b><?= count($rows) ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Patient No.</th><th>Patient</th><th>Date</th></tr></thead>
        <tbody>
        <?php $pc = -1; $pt = -1; foreach ($rows as $row):
            $cco = (int)$row['CCode']; $tco = (int)$row['TCode'];
            if ($cco !== $pc): $pc = $cco; $pt = -1; ?>
                <tr class="grp">
                    <td colspan="3">
                        <span class="kbd">C-<?= str_pad((string)$cco, 3, '0', STR_PAD_LEFT) ?></span>
                        &nbsp;<?= htmlspecialchars($row['Complaint']) ?>
                    </td>
                </tr>
            <?php endif;
            if ($tco !== $pt): $pt = $tco; ?>
                <tr class="sub"><td colspan="3">&rarr; T-<?= str_pad((string)$tco, 3, '0', STR_PAD_LEFT) ?> &middot; <?= htmlspecialchars($row['Treatment']) ?></td></tr>
            <?php endif; $pn = (int)$row['PNo']; ?>
            <tr>
                <td><span class="kbd">P-<?= str_pad((string)$pn, 4, '0', STR_PAD_LEFT) ?></span></td>
                <td>
                    <a href="patient_record.php?pno=<?= $pn ?>" style="color:var(--text);text-decoration:none">
                        <b><?= htmlspecialchars($row['Patient_Name']) ?></b>
                    </a>
                </td>
                <td><?= fmtDate($row['StartDate']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

<?php elseif ($r === 9):
    $docs = $pdo->query("SELECT DNo, Doctor_Name, Position FROM DOCTOR ORDER BY Doctor_Name")->fetchAll();
    ?>
    <form class="report-form" method="get" action="reports.php">
        <input type="hidden" name="r" value="9">
        <div class="form-row">
            <div class="field">
                <label for="dno">Doctor</label>
                <select id="dno" name="dno" required>
                    <option value="" disabled <?= $dno === 0 ? 'selected' : '' ?>>&mdash; Select doctor &mdash;</option>
                    <?php foreach ($docs as $d): ?>
                        <option value="<?= (int)$d['DNo'] ?>" <?= $dno === (int)$d['DNo'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['Doctor_Name']) ?> &middot; <?= htmlspecialchars($d['Position']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field" style="flex:0 0 180px">
                <label>&nbsp;</label>
                <button class="btn btn-primary btn-submit">Run query</button>
            </div>
        </div>
    </form>
    <?php if ($dno > 0):
        $st = $pdo->prepare("
            SELECT pr.Date, pr.Grade, d.Doctor_Name, d.Position
            FROM PERFORMANCE_RECORD pr
            JOIN DOCTOR d ON d.DNo = pr.DNo
            WHERE pr.DNo = :d
            ORDER BY pr.Date DESC
        ");
        $st->execute([':d' => $dno]);
        $rows = $st->fetchAll();
    ?>
        <div class="metric-row">
            <span class="metric">Reviews <b><?= count($rows) ?></b></span>
            <?php if (!empty($rows)): ?>
                <span class="metric">Doctor <b><?= htmlspecialchars($rows[0]['Doctor_Name']) ?></b></span>
            <?php endif; ?>
        </div>
        <?php if (!empty($rows)): ?>
            <div class="tbl-scroll">
            <table class="tbl">
                <thead><tr><th>Review Date</th><th>Grade</th><th>Doctor</th><th>Position</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= fmtDate($row['Date']) ?></td>
                        <td><span class="badge <?= gradeBadge($row['Grade']) ?>" style="font-size:13px;padding:4px 14px"><?= htmlspecialchars($row['Grade']) ?></span></td>
                        <td><?= htmlspecialchars($row['Doctor_Name']) ?></td>
                        <td><?= htmlspecialchars($row['Position']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="empty"><h3>No performance reviews</h3><p>Doctor #<?= $dno ?> has no entries in <code>PERFORMANCE_RECORD</code>.</p></div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Select a doctor above to load their performance history.
        </div>
    <?php endif; ?>

<?php elseif ($r === 10):
    $pats = $pdo->query("SELECT PNo, Patient_Name FROM PATIENT ORDER BY PNo")->fetchAll();
    ?>
    <form class="report-form" method="get" action="reports.php">
        <input type="hidden" name="r" value="10">
        <div class="form-row">
            <div class="field">
                <label for="pno">Patient</label>
                <select id="pno" name="pno" required>
                    <option value="" disabled <?= $pno === 0 ? 'selected' : '' ?>>&mdash; Select patient &mdash;</option>
                    <?php foreach ($pats as $p): ?>
                        <option value="<?= (int)$p['PNo'] ?>" <?= $pno === (int)$p['PNo'] ? 'selected' : '' ?>>
                            P-<?= str_pad((string)(int)$p['PNo'], 4, '0', STR_PAD_LEFT) ?> &middot; <?= htmlspecialchars($p['Patient_Name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field" style="flex:0 0 180px">
                <label>&nbsp;</label>
                <button class="btn btn-primary btn-submit">Run query</button>
            </div>
        </div>
    </form>
    <?php if ($pno > 0):
        $st = $pdo->prepare("
            SELECT p.PNo, p.Patient_Name, p.DOB, p.WName, p.BNo, p.CUNo,
                   pd.Doctor_Name AS PrimaryDoc, pd.Position AS PrimaryPos
            FROM PATIENT p
            LEFT JOIN DOCTOR pd ON pd.DNo = p.DNo
            WHERE p.PNo = :p
        ");
        $st->execute([':p' => $pno]);
        $pat = $st->fetch();

        $st2 = $pdo->prepare("
            SELECT mh.StartDate, mh.EndDate,
                   c.Description AS Complaint, c.CCode,
                   t.Description AS Treatment, t.TCode,
                   d.Doctor_Name AS Attending, d.Position AS AttPos, d.DNo
            FROM MedicalHistory mh
            JOIN COMPLAINT c ON c.CCode = mh.CCode
            JOIN TREATMENT t ON t.TCode = mh.TCode
            JOIN DOCTOR    d ON d.DNo   = mh.DNo_Oversees
            WHERE mh.PNo = :p
            ORDER BY mh.StartDate DESC
        ");
        $st2->execute([':p' => $pno]);
        $hist = $st2->fetchAll();
    ?>
        <?php if ($pat): ?>
            <div class="kpi-grid">
                <div class="kpi"><label>Patient No.</label><b>P-<?= str_pad((string)(int)$pat['PNo'], 4, '0', STR_PAD_LEFT) ?></b></div>
                <div class="kpi"><label>Patient</label><b style="font-size:14px"><?= htmlspecialchars($pat['Patient_Name']) ?></b><span><?= fmtDate($pat['DOB']) ?></span></div>
                <div class="kpi"><label>Ward / Bed</label><b style="font-size:14px"><?= htmlspecialchars($pat['WName']) ?></b><span>Bed <?= (int)$pat['BNo'] ?></span></div>
                <div class="kpi"><label>Care Unit</label><b><?= !empty($pat['CUNo']) ? htmlspecialchars($pat['CUNo']) : '&mdash;' ?></b></div>
                <div class="kpi"><label>Primary Doctor</label><b style="font-size:14px"><?= !empty($pat['PrimaryDoc']) ? htmlspecialchars($pat['PrimaryDoc']) : '&mdash;' ?></b><span><?= !empty($pat['PrimaryPos']) ? htmlspecialchars($pat['PrimaryPos']) : '' ?></span></div>
                <div class="kpi"><label>History Entries</label><b><?= count($hist) ?></b></div>
            </div>
            <div class="tbl-scroll">
            <table class="tbl">
                <thead><tr><th>From</th><th>To</th><th>Complaint</th><th>Treatment</th><th>Attending</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($hist as $row): ?>
                    <tr>
                        <td><?= fmtDate($row['StartDate']) ?></td>
                        <td><?= fmtDate($row['EndDate']) ?></td>
                        <td>
                            <b><?= htmlspecialchars($row['Complaint']) ?></b>
                            <span class="dim" style="display:block;font-size:11px;margin-top:2px">C-<?= (int)$row['CCode'] ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['Treatment']) ?></td>
                        <td>
                            <a href="consultant_record.php?dno=<?= (int)$row['DNo'] ?>" style="color:var(--text);text-decoration:none">
                                <?= htmlspecialchars($row['Attending']) ?>
                            </a>
                            <span class="dim" style="display:block;font-size:11px;margin-top:2px"><?= htmlspecialchars($row['AttPos']) ?></span>
                        </td>
                        <td>
                            <?= empty($row['EndDate']) ? '<span class="badge warn">Active</span>' : '<span class="badge good">Closed</span>' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($hist)): ?>
                    <tr><td colspan="6" class="dim" style="text-align:center;padding:30px">No medical history on file.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="empty"><h3>Patient not found</h3></div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Pick a patient above to load their full medical record.
        </div>
    <?php endif; ?>

<?php elseif ($r === 11):
    $cmps = $pdo->query("SELECT CCode, Description FROM COMPLAINT ORDER BY CCode")->fetchAll();
    if ($frm === '') $frm = '2024-01-01';
    if ($to  === '') $to  = '2025-12-31';
    ?>
    <form class="report-form" method="get" action="reports.php">
        <input type="hidden" name="r" value="11">
        <div class="form-row">
            <div class="field">
                <label for="cc">Complaint</label>
                <select id="cc" name="cc" required>
                    <option value="" disabled <?= $cc === 0 ? 'selected' : '' ?>>&mdash; Select complaint &mdash;</option>
                    <?php foreach ($cmps as $c): ?>
                        <option value="<?= (int)$c['CCode'] ?>" <?= $cc === (int)$c['CCode'] ? 'selected' : '' ?>>
                            C-<?= str_pad((string)(int)$c['CCode'], 3, '0', STR_PAD_LEFT) ?> &middot; <?= htmlspecialchars($c['Description']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field" style="flex:0 0 180px">
                <label for="from">From</label>
                <input type="date" id="from" name="from" value="<?= htmlspecialchars($frm) ?>" required>
            </div>
            <div class="field" style="flex:0 0 180px">
                <label for="to">To</label>
                <input type="date" id="to" name="to" value="<?= htmlspecialchars($to) ?>" required>
            </div>
            <div class="field" style="flex:0 0 160px">
                <label>&nbsp;</label>
                <button class="btn btn-primary btn-submit">Run query</button>
            </div>
        </div>
    </form>
    <?php if ($cc > 0):
        $st = $pdo->prepare("
            SELECT t.TCode, t.Description AS Treatment,
                   c.Description AS Complaint,
                   p.PNo, p.Patient_Name,
                   d.Doctor_Name AS Attending,
                   mh.StartDate, mh.EndDate
            FROM MedicalHistory mh
            JOIN TREATMENT t ON t.TCode = mh.TCode
            JOIN COMPLAINT c ON c.CCode = mh.CCode
            JOIN PATIENT   p ON p.PNo   = mh.PNo
            JOIN DOCTOR    d ON d.DNo   = mh.DNo_Oversees
            WHERE mh.CCode = :c
              AND mh.StartDate BETWEEN :a AND :b
            ORDER BY t.Description
        ");
        $st->execute([':c' => $cc, ':a' => $frm, ':b' => $to]);
        $rows = $st->fetchAll();
    ?>
        <div class="metric-row">
            <span class="metric">Window <b><?= fmtDate($frm) ?> &rarr; <?= fmtDate($to) ?></b></span>
            <span class="metric">Records <b><?= count($rows) ?></b></span>
        </div>
        <?php if (!empty($rows)): ?>
            <div class="tbl-scroll">
            <table class="tbl">
                <thead><tr><th>Treatment</th><th>Complaint</th><th>Patient</th><th>Attending</th><th>Started</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td>
                            <b><?= htmlspecialchars($row['Treatment']) ?></b>
                            <span class="dim" style="display:block;font-size:11px;margin-top:2px">T-<?= (int)$row['TCode'] ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['Complaint']) ?></td>
                        <td>
                            <a href="patient_record.php?pno=<?= (int)$row['PNo'] ?>" style="color:var(--text);text-decoration:none">
                                <?= htmlspecialchars($row['Patient_Name']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($row['Attending']) ?></td>
                        <td><?= fmtDate($row['StartDate']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="empty"><h3>No matching treatments</h3><p>No <code>MedicalHistory</code> rows for that complaint within the date range.</p></div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Pick a complaint and a date range to run the query.
        </div>
    <?php endif; ?>

<?php elseif ($r === 12):
    $sql = "
        SELECT 'Doctor' AS Cat, Position, COUNT(*) AS Cnt
        FROM DOCTOR
        GROUP BY Position
        UNION ALL
        SELECT 'Nurse', 'Day Sister',    COUNT(*) FROM DAY_SISTER
        UNION ALL
        SELECT 'Nurse', 'Night Sister',  COUNT(*) FROM NIGHT_SISTER
        UNION ALL
        SELECT 'Nurse', 'Staff Nurse',   COUNT(*) FROM STAFF_NURSE
        UNION ALL
        SELECT 'Nurse', 'Non-Reg Nurse', COUNT(*) FROM NON_REG_NURSE
    ";
    $rows = $pdo->query($sql)->fetchAll();
    usort($rows, fn($a, $b) => [$a['Cat'], -((int)$a['Cnt'])] <=> [$b['Cat'], -((int)$b['Cnt'])]);
    $tot = array_sum(array_map(fn($x) => (int)$x['Cnt'], $rows));
    ?>
    <div class="metric-row">
        <span class="metric">Distinct positions <b><?= count($rows) ?></b></span>
        <span class="metric">Total staff <b><?= $tot ?></b></span>
    </div>
    <div class="tbl-scroll">
    <table class="tbl">
        <thead><tr><th>Category</th><th>Position</th><th style="text-align:right">Headcount</th><th>Distribution</th></tr></thead>
        <tbody>
        <?php $maxC = max(1, max(array_map(fn($x) => (int)$x['Cnt'], $rows))); foreach ($rows as $row): $cnt = (int)$row['Cnt']; $w = (int)round($cnt / $maxC * 100); ?>
            <tr>
                <td>
                    <span class="badge <?= $row['Cat'] === 'Doctor' ? '' : 'good' ?>"><?= htmlspecialchars($row['Cat']) ?></span>
                </td>
                <td><b><?= htmlspecialchars($row['Position']) ?></b></td>
                <td style="text-align:right;font-family:'JetBrains Mono',monospace;font-weight:700"><?= $cnt ?></td>
                <td style="width:40%">
                    <div style="height:8px;border-radius:100px;background:var(--surface-2);overflow:hidden;border:1px solid var(--border)">
                        <div style="height:100%;width:<?= $w ?>%;background:var(--grad-1);border-radius:100px"></div>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

<?php endif;

} catch (PDOException $e) { ?>
    <div class="alert err">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Query error: <?= htmlspecialchars($e->getMessage()) ?>
    </div>
<?php } ?>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
