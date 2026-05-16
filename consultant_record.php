<?php
require_once __DIR__ . '/db.php';

$dno  = isset($_GET['dno']) ? (int)$_GET['dno'] : 0;
$doc  = null;
$phs  = [];
$pex  = [];
$prf  = [];
$pts  = 0;
$err  = '';

if ($dno > 0) {
    try {
        $st = $pdo->prepare("
            SELECT d.DNo, d.Doctor_Name, d.DOJ, d.Position, d.ConsultantDNo,
                   c.Doctor_Name AS ConsultantName, c.Position AS ConsultantPos
            FROM DOCTOR d
            LEFT JOIN DOCTOR c ON c.DNo = d.ConsultantDNo
            WHERE d.DNo = :d
        ");
        $st->execute([':d' => $dno]);
        $doc = $st->fetch();

        if ($doc) {
            $st1 = $pdo->prepare("SELECT PhoneNo FROM DOCTOR_PhoneNo WHERE DNo = :d");
            $st1->execute([':d' => $dno]);
            $phs = $st1->fetchAll(PDO::FETCH_COLUMN);

            $st2 = $pdo->prepare("
                SELECT Position, FromDate, ToDate, Establishment
                FROM PExperience WHERE DNo = :d
                ORDER BY FromDate DESC
            ");
            $st2->execute([':d' => $dno]);
            $pex = $st2->fetchAll();

            $st3 = $pdo->prepare("
                SELECT Date, Grade FROM PERFORMANCE_RECORD
                WHERE DNo = :d ORDER BY Date DESC
            ");
            $st3->execute([':d' => $dno]);
            $prf = $st3->fetchAll();

            $st4 = $pdo->prepare("SELECT COUNT(*) FROM PATIENT_DOCTOR WHERE DNo = :d");
            $st4->execute([':d' => $dno]);
            $pts = (int)$st4->fetchColumn();
        } else {
            $err = "No doctor found with Staff No. $dno";
        }
    } catch (PDOException $e) {
        $err = 'Query error: ' . $e->getMessage();
    }
}

function fmtDate(?string $d): string {
    if (!$d) return 'Present';
    $t = strtotime($d);
    return $t ? date('M Y', $t) : htmlspecialchars($d);
}

function fmtFull(?string $d): string {
    if (!$d) return '&mdash;';
    $t = strtotime($d);
    return $t ? date('d M Y', $t) : htmlspecialchars($d);
}

function tenure(?string $a, ?string $b): string {
    $ta = $a ? strtotime($a) : 0;
    $tb = $b ? strtotime($b) : time();
    if (!$ta) return '-';
    $yr = (int)floor(($tb - $ta) / 31557600);
    $mo = (int)floor((($tb - $ta) % 31557600) / 2629800);
    if ($yr <= 0) return $mo . ' mo';
    return $yr . 'y ' . $mo . 'm';
}

function gradeBadge(string $g): string {
    $g = trim($g);
    if (str_starts_with($g, 'A')) return 'good';
    if (str_starts_with($g, 'B')) return '';
    if (str_starts_with($g, 'C')) return 'warn';
    return 'bad';
}

$ttl = 'Consultant Record';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <span class="hero-tag">Manual Record &middot; Consultant Lookup</span>
    <h1><span class="grad">Consultant</span> &amp; Doctor Record</h1>
    <p>Enter a doctor's staff number to retrieve their profile, prior experience and performance grade history.</p>
</section>

<form class="form-card" method="get" action="consultant_record.php">
    <div class="form-row">
        <div class="field field-fixed">
            <label for="dno">Staff No. (DNo)</label>
            <input id="dno" name="dno" type="number" min="1" placeholder="e.g. 1"
                   value="<?= $dno > 0 ? (int)$dno : '' ?>" required autofocus>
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

<?php if ($doc):
    $dn  = (int)$doc['DNo'];
    $nm  = $doc['Doctor_Name'];
    $bit = preg_replace('/^Dr\.?\s*/i', '', $nm);
    $ini = strtoupper(substr($bit, 0, 1) . substr(strstr($bit . ' ', ' '), 1, 1));
?>
    <div class="form-card">
        <div class="profile-head">
            <div class="profile-av g2"><?= htmlspecialchars($ini) ?></div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($nm) ?></h2>
                <p>
                    <span class="kbd">D-<?= str_pad((string)$dn, 4, '0', STR_PAD_LEFT) ?></span>
                    <span class="dot-sep"></span>
                    <?= htmlspecialchars($doc['Position']) ?>
                    <span class="dot-sep"></span>
                    Joined <?= fmtFull($doc['DOJ']) ?>
                </p>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label>Position</label>
                <b><?= htmlspecialchars($doc['Position']) ?></b>
            </div>
            <div class="info-item">
                <label>Date of Joining</label>
                <b><?= fmtFull($doc['DOJ']) ?></b>
                <span class="sub"><?= tenure($doc['DOJ'], null) ?> service</span>
            </div>
            <div class="info-item">
                <label>Reports To</label>
                <?php if (!empty($doc['ConsultantName'])): ?>
                    <b>
                        <a href="consultant_record.php?dno=<?= (int)$doc['ConsultantDNo'] ?>" style="color:var(--text);text-decoration:none;border-bottom:1px dashed var(--border-2)">
                            <?= htmlspecialchars($doc['ConsultantName']) ?>
                        </a>
                    </b>
                    <span class="sub"><?= htmlspecialchars($doc['ConsultantPos']) ?></span>
                <?php else: ?>
                    <b>&mdash;</b>
                    <span class="sub">Top-level consultant</span>
                <?php endif; ?>
            </div>
            <div class="info-item">
                <label>Phone Numbers</label>
                <?php if (!empty($phs)): ?>
                    <div class="tag-row" style="margin-top:4px">
                        <?php foreach ($phs as $p): ?>
                            <span class="kbd"><?= htmlspecialchars($p) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <b>&mdash;</b>
                <?php endif; ?>
            </div>
            <div class="info-item">
                <label>Patients Consulted</label>
                <b><?= $pts ?></b>
                <span class="sub">via PATIENT_DOCTOR</span>
            </div>
            <div class="info-item">
                <label>Performance Records</label>
                <b><?= count($prf) ?></b>
                <span class="sub">graded reviews</span>
            </div>
        </div>
    </div>

    <div class="split">
        <div class="tbl-wrap">
            <div class="section-head">
                <div>
                    <h2>Previous experience</h2>
                    <p>Posts held prior to current position</p>
                </div>
                <span class="badge"><?= count($pex) ?> entries</span>
            </div>
            <?php if (!empty($pex)): ?>
                <div class="tbl-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>Establishment</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Tenure</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pex as $e): ?>
                            <tr>
                                <td><b><?= htmlspecialchars($e['Position']) ?></b></td>
                                <td><?= htmlspecialchars($e['Establishment']) ?></td>
                                <td><?= fmtDate($e['FromDate']) ?></td>
                                <td><?= fmtDate($e['ToDate']) ?></td>
                                <td><span class="badge"><?= tenure($e['FromDate'], $e['ToDate']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php else: ?>
                <div class="empty">
                    <h3>No prior experience logged</h3>
                    <p>Nothing recorded in <code>PExperience</code> for this doctor.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="list-wrap">
            <div class="section-head">
                <div>
                    <h2>Performance grades</h2>
                    <p>Most recent reviews first</p>
                </div>
            </div>
            <?php if (!empty($prf)): ?>
                <div class="dl-list">
                    <?php foreach ($prf as $g): ?>
                        <div class="dl-row">
                            <label><?= fmtFull($g['Date']) ?></label>
                            <div>
                                <span class="badge <?= gradeBadge($g['Grade']) ?>" style="font-size:13px;padding:4px 14px">
                                    <?= htmlspecialchars($g['Grade']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty">
                    <h3>No reviews yet</h3>
                    <p>No entries in <code>PERFORMANCE_RECORD</code>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php elseif ($dno === 0 && !$err): ?>
    <div class="alert info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        Try staff numbers <span class="kbd">1</span>&ndash;<span class="kbd">12</span> from the seed data. Consultants are 1, 3, 5, 7, 9, 11.
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
