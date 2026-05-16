<?php
require_once __DIR__ . '/db.php';

$wn   = isset($_GET['wn']) ? trim((string)$_GET['wn']) : '';
$ward = null;
$ds   = [];
$ns   = [];
$nrs  = [];
$pts  = [];
$err  = '';

$wList = [];
try {
    $wList = $pdo->query("SELECT WName, SName FROM WARD ORDER BY WName")->fetchAll();
} catch (PDOException $e) {
    $err = 'Could not load ward list: ' . $e->getMessage();
}

if ($wn !== '') {
    try {
        $st = $pdo->prepare("
            SELECT w.WName, w.SName,
                   (SELECT COUNT(*) FROM BED     b WHERE b.WName = w.WName) AS Beds,
                   (SELECT COUNT(*) FROM PATIENT p WHERE p.WName = w.WName) AS Pats,
                   (SELECT COUNT(*) FROM NURSE   n WHERE n.WName = w.WName) AS Nrs
            FROM WARD w WHERE w.WName = :w
        ");
        $st->execute([':w' => $wn]);
        $ward = $st->fetch();

        if ($ward) {
            $st1 = $pdo->prepare("
                SELECT n.NID, n.NName, n.Qualification, ds.DSNo
                FROM NURSE n JOIN DAY_SISTER ds ON ds.NID = n.NID
                WHERE n.WName = :w ORDER BY n.NName
            ");
            $st1->execute([':w' => $wn]);
            $ds = $st1->fetchAll();

            $st2 = $pdo->prepare("
                SELECT n.NID, n.NName, n.Qualification, ns.NSNo
                FROM NURSE n JOIN NIGHT_SISTER ns ON ns.NID = n.NID
                WHERE n.WName = :w ORDER BY n.NName
            ");
            $st2->execute([':w' => $wn]);
            $ns = $st2->fetchAll();

            $st3 = $pdo->prepare("
                SELECT n.NID, n.NName, n.Qualification,
                       CASE
                         WHEN sn.NID  IS NOT NULL THEN 'Staff Nurse'
                         WHEN nrn.NID IS NOT NULL THEN 'Non-Reg Nurse'
                         WHEN ds.NID  IS NOT NULL THEN 'Day Sister'
                         WHEN nis.NID IS NOT NULL THEN 'Night Sister'
                         ELSE 'Nurse'
                       END AS Role
                FROM NURSE n
                LEFT JOIN STAFF_NURSE   sn  ON sn.NID  = n.NID
                LEFT JOIN NON_REG_NURSE nrn ON nrn.NID = n.NID
                LEFT JOIN DAY_SISTER    ds  ON ds.NID  = n.NID
                LEFT JOIN NIGHT_SISTER  nis ON nis.NID = n.NID
                WHERE n.WName = :w
                ORDER BY Role, n.NName
            ");
            $st3->execute([':w' => $wn]);
            $nrs = $st3->fetchAll();

            $st4 = $pdo->prepare("
                SELECT p.PNo, p.Patient_Name, p.CUNo, p.BNo,
                       d.Doctor_Name AS Consultant, d.DNo,
                       (SELECT MIN(StartDate) FROM MedicalHistory mh WHERE mh.PNo = p.PNo) AS Admitted
                FROM PATIENT p
                LEFT JOIN DOCTOR d ON d.DNo = p.DNo
                WHERE p.WName = :w
                ORDER BY p.BNo, p.Patient_Name
            ");
            $st4->execute([':w' => $wn]);
            $pts = $st4->fetchAll();
        } else {
            $err = "Ward '$wn' not found.";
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

$ttl = 'Ward Record';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <span class="hero-tag">Manual Record &middot; Ward Lookup</span>
    <h1><span class="grad">Ward</span> Information</h1>
    <p>Select a ward to view its specialty, sisters and nurses on duty, plus the full roster of admitted patients with their care unit, bed, consultant and admission date.</p>
</section>

<form class="form-card" method="get" action="ward_record.php">
    <div class="form-row">
        <div class="field">
            <label for="wn">Ward Name</label>
            <select id="wn" name="wn" required>
                <option value="" disabled <?= $wn === '' ? 'selected' : '' ?>>&mdash; Choose a ward &mdash;</option>
                <?php foreach ($wList as $w): ?>
                    <option value="<?= htmlspecialchars($w['WName']) ?>" <?= $wn === $w['WName'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($w['WName']) ?> &middot; <?= htmlspecialchars($w['SName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="flex:0 0 200px">
            <label>&nbsp;</label>
            <button class="btn btn-primary btn-submit" type="submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Load Ward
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

<?php if ($ward): $ini = strtoupper(substr($ward['WName'], 0, 2)); ?>
    <div class="form-card">
        <div class="profile-head">
            <div class="profile-av g3"><?= htmlspecialchars($ini) ?></div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($ward['WName']) ?></h2>
                <p>
                    <span class="kbd"><?= htmlspecialchars($ward['SName']) ?></span>
                    <span class="dot-sep"></span>
                    <?= (int)$ward['Beds'] ?> beds
                    <span class="dot-sep"></span>
                    <?= (int)$ward['Pats'] ?> patients
                    <span class="dot-sep"></span>
                    <?= (int)$ward['Nrs'] ?> nurses
                </p>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label>Specialty</label>
                <b><?= htmlspecialchars($ward['SName']) ?></b>
            </div>
            <div class="info-item">
                <label>Day Sisters</label>
                <b><?= count($ds) ?></b>
                <span class="sub"><?= count($ds) > 0 ? htmlspecialchars(implode(', ', array_column($ds, 'NName'))) : '&mdash;' ?></span>
            </div>
            <div class="info-item">
                <label>Night Sisters</label>
                <b><?= count($ns) ?></b>
                <span class="sub"><?= count($ns) > 0 ? htmlspecialchars(implode(', ', array_column($ns, 'NName'))) : '&mdash;' ?></span>
            </div>
            <div class="info-item">
                <label>Bed Occupancy</label>
                <b><?= (int)$ward['Pats'] ?> / <?= (int)$ward['Beds'] ?></b>
                <span class="sub"><?= (int)$ward['Beds'] > 0 ? (int)round((int)$ward['Pats'] / (int)$ward['Beds'] * 100) : 0 ?>% utilised</span>
            </div>
        </div>
    </div>

    <div class="split">
        <div class="tbl-wrap">
            <div class="section-head">
                <div>
                    <h2>Nursing staff</h2>
                    <p>All nurses assigned to <?= htmlspecialchars($ward['WName']) ?></p>
                </div>
            </div>
            <?php if (!empty($nrs)): ?>
                <div class="tbl-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>NID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Qualification</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nrs as $n): ?>
                            <tr>
                                <td><span class="kbd">N-<?= str_pad((string)(int)$n['NID'], 3, '0', STR_PAD_LEFT) ?></span></td>
                                <td><b><?= htmlspecialchars($n['NName']) ?></b></td>
                                <td>
                                    <?php
                                        $rl = $n['Role'];
                                        $cls = 'badge';
                                        if ($rl === 'Day Sister')      $cls .= ' good';
                                        elseif ($rl === 'Night Sister') $cls .= ' warn';
                                        elseif ($rl === 'Non-Reg Nurse') $cls .= ' bad';
                                    ?>
                                    <span class="<?= $cls ?>"><?= htmlspecialchars($rl) ?></span>
                                </td>
                                <td><?= htmlspecialchars($n['Qualification']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php else: ?>
                <div class="empty"><h3>No nurses assigned</h3></div>
            <?php endif; ?>
        </div>

        <div class="list-wrap">
            <div class="section-head">
                <div>
                    <h2>Sisters on duty</h2>
                    <p>Day &amp; night sister contacts</p>
                </div>
            </div>
            <div class="list">
                <?php foreach ($ds as $d): ?>
                    <div class="list-item">
                        <div class="li-av" style="background:var(--grad-3)"><?= strtoupper(substr($d['NName'], 6, 2)) ?></div>
                        <div class="li-info">
                            <b><?= htmlspecialchars($d['NName']) ?></b>
                            <span>Day Sister &middot; DSNo <?= (int)$d['DSNo'] ?></span>
                        </div>
                        <div class="li-meta"><?= htmlspecialchars($d['Qualification']) ?></div>
                    </div>
                <?php endforeach; ?>
                <?php foreach ($ns as $d): ?>
                    <div class="list-item">
                        <div class="li-av" style="background:var(--grad-2)"><?= strtoupper(substr($d['NName'], 6, 2)) ?></div>
                        <div class="li-info">
                            <b><?= htmlspecialchars($d['NName']) ?></b>
                            <span>Night Sister &middot; NSNo <?= (int)$d['NSNo'] ?></span>
                        </div>
                        <div class="li-meta"><?= htmlspecialchars($d['Qualification']) ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($ds) && empty($ns)): ?>
                    <div class="empty"><h3>No sisters assigned</h3><p>Neither day nor night sisters are listed for this ward.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="tbl-wrap">
        <div class="section-head">
            <div>
                <h2>Admitted patients</h2>
                <p>All patients currently assigned to this ward</p>
            </div>
            <span class="badge"><?= count($pts) ?> records</span>
        </div>
        <?php if (!empty($pts)): ?>
            <div class="tbl-scroll">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Patient No.</th>
                        <th>Name</th>
                        <th>Care Unit</th>
                        <th>Bed</th>
                        <th>Consultant</th>
                        <th>Admitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pts as $p): $pn = (int)$p['PNo']; ?>
                        <tr>
                            <td><span class="kbd">P-<?= str_pad((string)$pn, 4, '0', STR_PAD_LEFT) ?></span></td>
                            <td>
                                <a href="patient_record.php?pno=<?= $pn ?>" style="color:var(--text);font-weight:600;text-decoration:none">
                                    <?= htmlspecialchars($p['Patient_Name']) ?>
                                </a>
                            </td>
                            <td><?= !empty($p['CUNo']) ? htmlspecialchars($p['CUNo']) : '&mdash;' ?></td>
                            <td><b><?= (int)$p['BNo'] ?></b></td>
                            <td>
                                <?php if (!empty($p['Consultant'])): ?>
                                    <a href="consultant_record.php?dno=<?= (int)$p['DNo'] ?>" style="color:var(--text);text-decoration:none">
                                        <?= htmlspecialchars($p['Consultant']) ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color:var(--text-3)">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td><?= fmtDate($p['Admitted']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <h3>No patients admitted</h3>
                <p>This ward currently has no assigned patients.</p>
            </div>
        <?php endif; ?>
    </div>
<?php elseif ($wn === '' && !$err): ?>
    <div class="alert info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        Pick a ward from the dropdown above to load its full record.
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
