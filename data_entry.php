<?php
require_once __DIR__ . '/db.php';

$msg = '';
$err = '';

function posted(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
}

function postedIntOrNull(string $key): ?int
{
    $v = posted($key);
    if ($v === '') {
        return null;
    }
    return filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
}

function csvPhones(string $raw): array
{
    $parts = preg_split('/[,\s]+/', $raw) ?: [];
    $out = [];
    foreach ($parts as $p) {
        $p = trim($p);
        if ($p !== '') {
            $out[] = $p;
        }
    }
    return array_values(array_unique($out));
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = posted('action');

        if ($action === 'add_doctor') {
            $name = posted('doctor_name');
            $doj = posted('doctor_doj');
            $pos = posted('doctor_position');
            $consultant = postedIntOrNull('doctor_consultant');
            $phones = csvPhones(posted('doctor_phones'));

            if ($name === '' || $doj === '' || $pos === '') {
                throw new RuntimeException('Doctor name, DOJ and position are required.');
            }

            $pdo->beginTransaction();
            $st = $pdo->prepare("
                INSERT INTO DOCTOR (Doctor_Name, DOJ, Position, ConsultantDNo)
                OUTPUT INSERTED.DNo
                VALUES (:name, :doj, :pos, :consultant)
            ");
            $st->execute([
                ':name' => $name,
                ':doj' => $doj,
                ':pos' => $pos,
                ':consultant' => $consultant,
            ]);
            $doctorId = (int)$st->fetchColumn();
            if ($doctorId <= 0) {
                throw new RuntimeException('Failed to create doctor record.');
            }

            if (!empty($phones)) {
                $sp = $pdo->prepare("INSERT INTO DOCTOR_PhoneNo (DNo, PhoneNo) VALUES (:d, :ph)");
                foreach ($phones as $ph) {
                    $sp->execute([':d' => $doctorId, ':ph' => $ph]);
                }
            }
            $pdo->commit();
            $msg = "Doctor added successfully. New DNo: {$doctorId}.";
        } elseif ($action === 'add_nurse') {
            $name = posted('nurse_name');
            $address = posted('nurse_address');
            $qual = posted('nurse_qualification');
            $ward = posted('nurse_ward');
            $role = posted('nurse_role');
            $roleNo = postedIntOrNull('nurse_role_no');
            $phones = csvPhones(posted('nurse_phones'));

            if ($name === '' || $address === '' || $qual === '' || $ward === '' || $role === '') {
                throw new RuntimeException('Nurse name, address, qualification, ward and role are required.');
            }
            if ($roleNo === null) {
                throw new RuntimeException('Role number is required (e.g. DSNo/NSNo/SNo/NRNo).');
            }

            $pdo->beginTransaction();
            $st = $pdo->prepare("
                INSERT INTO NURSE (NName, Address, Qualification, WName)
                OUTPUT INSERTED.NID
                VALUES (:name, :addr, :qual, :ward)
            ");
            $st->execute([
                ':name' => $name,
                ':addr' => $address,
                ':qual' => $qual,
                ':ward' => $ward,
            ]);
            $nurseId = (int)$st->fetchColumn();
            if ($nurseId <= 0) {
                throw new RuntimeException('Failed to create nurse record.');
            }

            if ($role === 'DAY_SISTER') {
                $sr = $pdo->prepare("INSERT INTO DAY_SISTER (NID, DSNo) VALUES (:nid, :no)");
            } elseif ($role === 'NIGHT_SISTER') {
                $sr = $pdo->prepare("INSERT INTO NIGHT_SISTER (NID, NSNo) VALUES (:nid, :no)");
            } elseif ($role === 'STAFF_NURSE') {
                $sr = $pdo->prepare("INSERT INTO STAFF_NURSE (NID, SNo) VALUES (:nid, :no)");
            } elseif ($role === 'NON_REG_NURSE') {
                $sr = $pdo->prepare("INSERT INTO NON_REG_NURSE (NID, NRNo) VALUES (:nid, :no)");
            } else {
                throw new RuntimeException('Invalid nurse role selected.');
            }
            $sr->execute([':nid' => $nurseId, ':no' => $roleNo]);

            if (!empty($phones)) {
                $sp = $pdo->prepare("INSERT INTO NURSE_PhoneNo (NID, PhoneNo) VALUES (:n, :ph)");
                foreach ($phones as $ph) {
                    $sp->execute([':n' => $nurseId, ':ph' => $ph]);
                }
            }
            $pdo->commit();
            $msg = "Nurse added successfully. New NID: {$nurseId}.";
        } elseif ($action === 'add_patient') {
            $name = posted('patient_name');
            $dob = posted('patient_dob');
            $ward = posted('patient_ward');
            $bed = postedIntOrNull('patient_bed');
            $careUnit = posted('patient_cu');
            $doctor = postedIntOrNull('patient_doctor');
            $phones = csvPhones(posted('patient_phones'));

            if ($name === '' || $dob === '' || $ward === '' || $bed === null) {
                throw new RuntimeException('Patient name, DOB, ward and bed are required.');
            }

            $pdo->beginTransaction();
            $st = $pdo->prepare("
                INSERT INTO PATIENT (Patient_Name, DOB, BNo, WName, CUNo, DNo)
                OUTPUT INSERTED.PNo
                VALUES (:name, :dob, :bed, :ward, :cu, :doc)
            ");
            $st->execute([
                ':name' => $name,
                ':dob' => $dob,
                ':bed' => $bed,
                ':ward' => $ward,
                ':cu' => $careUnit !== '' ? $careUnit : null,
                ':doc' => $doctor,
            ]);
            $patientId = (int)$st->fetchColumn();
            if ($patientId <= 0) {
                throw new RuntimeException('Failed to create patient record.');
            }

            if ($doctor !== null) {
                $spd = $pdo->prepare("INSERT INTO PATIENT_DOCTOR (PNo, DNo) VALUES (:p, :d)");
                $spd->execute([':p' => $patientId, ':d' => $doctor]);
            }

            if (!empty($phones)) {
                $sp = $pdo->prepare("INSERT INTO PATIENT_PhoneNo (PNo, PhoneNo) VALUES (:p, :ph)");
                foreach ($phones as $ph) {
                    $sp->execute([':p' => $patientId, ':ph' => $ph]);
                }
            }
            $pdo->commit();
            $msg = "Patient added successfully. New PNo: {$patientId}.";
        } elseif ($action === 'add_complaint') {
            $desc = posted('complaint_desc');
            if ($desc === '') {
                throw new RuntimeException('Complaint description is required.');
            }
            $st = $pdo->prepare("INSERT INTO COMPLAINT (Description) OUTPUT INSERTED.CCode VALUES (:d)");
            $st->execute([':d' => $desc]);
            $id = (int)$st->fetchColumn();
            $msg = "Complaint added successfully. New CCode: {$id}.";
        } elseif ($action === 'add_treatment') {
            $desc = posted('treatment_desc');
            if ($desc === '') {
                throw new RuntimeException('Treatment description is required.');
            }
            $st = $pdo->prepare("INSERT INTO TREATMENT (Description) OUTPUT INSERTED.TCode VALUES (:d)");
            $st->execute([':d' => $desc]);
            $id = (int)$st->fetchColumn();
            $msg = "Treatment added successfully. New TCode: {$id}.";
        } elseif ($action === 'add_history') {
            $pno = postedIntOrNull('history_pno');
            $start = posted('history_start');
            $end = posted('history_end');
            $dno = postedIntOrNull('history_dno');
            $ccode = postedIntOrNull('history_ccode');
            $tcode = postedIntOrNull('history_tcode');

            if ($pno === null || $start === '' || $dno === null || $ccode === null || $tcode === null) {
                throw new RuntimeException('Patient, start date, doctor, complaint and treatment are required.');
            }

            $st = $pdo->prepare("
                INSERT INTO MedicalHistory (PNo, StartDate, EndDate, DNo_Oversees, CCode, TCode)
                VALUES (:p, :s, :e, :d, :c, :t)
            ");
            $st->execute([
                ':p' => $pno,
                ':s' => $start,
                ':e' => $end !== '' ? $end : null,
                ':d' => $dno,
                ':c' => $ccode,
                ':t' => $tcode,
            ]);
            $msg = "Medical history entry added for patient {$pno}.";
        } else {
            throw new RuntimeException('Unsupported action.');
        }
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $err = $e->getMessage();
}

$wards = $pdo->query("SELECT WName, SName FROM WARD ORDER BY WName")->fetchAll();
$beds = $pdo->query("SELECT WName, BNo FROM BED ORDER BY WName, BNo")->fetchAll();
$careUnits = $pdo->query("SELECT CUNo, WName FROM CARE_UNIT ORDER BY WName, CUNo")->fetchAll();
$doctors = $pdo->query("SELECT DNo, Doctor_Name FROM DOCTOR ORDER BY Doctor_Name")->fetchAll();
$patients = $pdo->query("SELECT PNo, Patient_Name FROM PATIENT ORDER BY Patient_Name")->fetchAll();
$complaints = $pdo->query("SELECT CCode, Description FROM COMPLAINT ORDER BY CCode DESC")->fetchAll();
$treatments = $pdo->query("SELECT TCode, Description FROM TREATMENT ORDER BY TCode DESC")->fetchAll();

$ttl = 'Data Entry';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <span class="hero-tag">Module · Transactional Inserts</span>
    <h1><span class="grad">Data Entry</span> &amp; Record Creation</h1>
    <p>Create new doctors, nurses, patients, complaints, treatments, and medical-history rows directly from the app using validated inserts and prepared statements.</p>
</section>

<?php if ($msg): ?>
    <div class="alert info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if ($err): ?>
    <div class="alert err">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<div class="split">
    <div class="form-card">
        <div class="section-head">
            <div>
                <h2>Add Doctor</h2>
                <p>Creates `DOCTOR` and optional `DOCTOR_PhoneNo` records.</p>
            </div>
        </div>
        <form method="post" action="data_entry.php">
            <input type="hidden" name="action" value="add_doctor">
            <div class="form-row">
                <div class="field">
                    <label for="doctor_name">Doctor Name</label>
                    <input id="doctor_name" name="doctor_name" required placeholder="Dr. Ali Raza">
                </div>
                <div class="field field-fixed">
                    <label for="doctor_doj">Date of Joining</label>
                    <input id="doctor_doj" name="doctor_doj" type="date" required>
                </div>
            </div>
            <div class="form-row" style="margin-top:12px">
                <div class="field">
                    <label for="doctor_position">Position</label>
                    <input id="doctor_position" name="doctor_position" required placeholder="Consultant">
                </div>
                <div class="field">
                    <label for="doctor_consultant">Consultant (optional)</label>
                    <select id="doctor_consultant" name="doctor_consultant">
                        <option value="">None</option>
                        <?php foreach ($doctors as $d): ?>
                            <option value="<?= (int)$d['DNo'] ?>"><?= htmlspecialchars($d['Doctor_Name']) ?> (DNo <?= (int)$d['DNo'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="doctor_phones">Phones (comma-separated)</label>
                    <input id="doctor_phones" name="doctor_phones" placeholder="03001234567, 0421234567">
                </div>
            </div>
            <button class="btn btn-primary" style="margin-top:14px" type="submit">Insert Doctor</button>
        </form>
    </div>

    <div class="form-card">
        <div class="section-head">
            <div>
                <h2>Add Nurse</h2>
                <p>Creates `NURSE` + subtype row + optional `NURSE_PhoneNo`.</p>
            </div>
        </div>
        <form method="post" action="data_entry.php">
            <input type="hidden" name="action" value="add_nurse">
            <div class="form-row">
                <div class="field">
                    <label for="nurse_name">Nurse Name</label>
                    <input id="nurse_name" name="nurse_name" required placeholder="Nurse Sana">
                </div>
                <div class="field">
                    <label for="nurse_address">Address</label>
                    <input id="nurse_address" name="nurse_address" required placeholder="Street, City">
                </div>
            </div>
            <div class="form-row" style="margin-top:12px">
                <div class="field">
                    <label for="nurse_qualification">Qualification</label>
                    <input id="nurse_qualification" name="nurse_qualification" required placeholder="BSc Nursing">
                </div>
                <div class="field">
                    <label for="nurse_ward">Ward</label>
                    <select id="nurse_ward" name="nurse_ward" required>
                        <option value="">Select ward</option>
                        <?php foreach ($wards as $w): ?>
                            <option value="<?= htmlspecialchars($w['WName']) ?>"><?= htmlspecialchars($w['WName']) ?> · <?= htmlspecialchars($w['SName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row" style="margin-top:12px">
                <div class="field">
                    <label for="nurse_role">Role</label>
                    <select id="nurse_role" name="nurse_role" required>
                        <option value="">Select role</option>
                        <option value="DAY_SISTER">Day Sister</option>
                        <option value="NIGHT_SISTER">Night Sister</option>
                        <option value="STAFF_NURSE">Staff Nurse</option>
                        <option value="NON_REG_NURSE">Non-Reg Nurse</option>
                    </select>
                </div>
                <div class="field field-fixed">
                    <label for="nurse_role_no">Role Number</label>
                    <input id="nurse_role_no" name="nurse_role_no" type="number" min="1" required placeholder="e.g. 101">
                </div>
                <div class="field">
                    <label for="nurse_phones">Phones (comma-separated)</label>
                    <input id="nurse_phones" name="nurse_phones" placeholder="03001234567, 0421234567">
                </div>
            </div>
            <button class="btn btn-primary" style="margin-top:14px" type="submit">Insert Nurse</button>
        </form>
    </div>
</div>

<div class="split">
    <div class="form-card">
        <div class="section-head">
            <div>
                <h2>Add Patient</h2>
                <p>Creates `PATIENT`, optional `PATIENT_DOCTOR`, and optional phone rows.</p>
            </div>
        </div>
        <form method="post" action="data_entry.php">
            <input type="hidden" name="action" value="add_patient">
            <div class="form-row">
                <div class="field">
                    <label for="patient_name">Patient Name</label>
                    <input id="patient_name" name="patient_name" required placeholder="Ayesha Khan">
                </div>
                <div class="field field-fixed">
                    <label for="patient_dob">Date of Birth</label>
                    <input id="patient_dob" name="patient_dob" type="date" required>
                </div>
            </div>
            <div class="form-row" style="margin-top:12px">
                <div class="field">
                    <label for="patient_ward">Ward</label>
                    <select id="patient_ward" name="patient_ward" required>
                        <option value="">Select ward</option>
                        <?php foreach ($wards as $w): ?>
                            <option value="<?= htmlspecialchars($w['WName']) ?>"><?= htmlspecialchars($w['WName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field field-fixed">
                    <label for="patient_bed">Bed No.</label>
                    <input id="patient_bed" name="patient_bed" type="number" min="1" required placeholder="1">
                </div>
                <div class="field">
                    <label for="patient_cu">Care Unit (optional)</label>
                    <select id="patient_cu" name="patient_cu">
                        <option value="">None</option>
                        <?php foreach ($careUnits as $c): ?>
                            <option value="<?= htmlspecialchars($c['CUNo']) ?>"><?= htmlspecialchars($c['CUNo']) ?> · <?= htmlspecialchars($c['WName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row" style="margin-top:12px">
                <div class="field">
                    <label for="patient_doctor">Primary Doctor (optional)</label>
                    <select id="patient_doctor" name="patient_doctor">
                        <option value="">Unassigned</option>
                        <?php foreach ($doctors as $d): ?>
                            <option value="<?= (int)$d['DNo'] ?>"><?= htmlspecialchars($d['Doctor_Name']) ?> (DNo <?= (int)$d['DNo'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="patient_phones">Phones (comma-separated)</label>
                    <input id="patient_phones" name="patient_phones" placeholder="03001234567, 0421234567">
                </div>
            </div>
            <button class="btn btn-primary" style="margin-top:14px" type="submit">Insert Patient</button>
        </form>
    </div>

    <div class="form-card">
        <div class="section-head">
            <div>
                <h2>Add Complaint / Treatment</h2>
                <p>Create lookup values before adding medical history.</p>
            </div>
        </div>

        <form method="post" action="data_entry.php">
            <input type="hidden" name="action" value="add_complaint">
            <div class="form-row">
                <div class="field">
                    <label for="complaint_desc">Complaint Description</label>
                    <input id="complaint_desc" name="complaint_desc" required placeholder="Severe migraine with nausea">
                </div>
                <div class="field field-fixed">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-submit" type="submit">Insert Complaint</button>
                </div>
            </div>
        </form>

        <form method="post" action="data_entry.php" style="margin-top:14px">
            <input type="hidden" name="action" value="add_treatment">
            <div class="form-row">
                <div class="field">
                    <label for="treatment_desc">Treatment Description</label>
                    <input id="treatment_desc" name="treatment_desc" required placeholder="IV fluids and antiemetics">
                </div>
                <div class="field field-fixed">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-submit" type="submit">Insert Treatment</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="form-card">
    <div class="section-head">
        <div>
            <h2>Add Medical History</h2>
            <p>Creates a new `MedicalHistory` row linked to patient, doctor, complaint and treatment.</p>
        </div>
    </div>
    <form method="post" action="data_entry.php">
        <input type="hidden" name="action" value="add_history">
        <div class="form-row">
            <div class="field">
                <label for="history_pno">Patient</label>
                <select id="history_pno" name="history_pno" required>
                    <option value="">Select patient</option>
                    <?php foreach ($patients as $p): ?>
                        <option value="<?= (int)$p['PNo'] ?>"><?= htmlspecialchars($p['Patient_Name']) ?> (PNo <?= (int)$p['PNo'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="history_dno">Supervising Doctor</label>
                <select id="history_dno" name="history_dno" required>
                    <option value="">Select doctor</option>
                    <?php foreach ($doctors as $d): ?>
                        <option value="<?= (int)$d['DNo'] ?>"><?= htmlspecialchars($d['Doctor_Name']) ?> (DNo <?= (int)$d['DNo'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field field-fixed">
                <label for="history_start">Start Date</label>
                <input id="history_start" name="history_start" type="date" required>
            </div>
            <div class="field field-fixed">
                <label for="history_end">End Date (optional)</label>
                <input id="history_end" name="history_end" type="date">
            </div>
        </div>
        <div class="form-row" style="margin-top:12px">
            <div class="field">
                <label for="history_ccode">Complaint</label>
                <select id="history_ccode" name="history_ccode" required>
                    <option value="">Select complaint</option>
                    <?php foreach ($complaints as $c): ?>
                        <option value="<?= (int)$c['CCode'] ?>">C-<?= (int)$c['CCode'] ?> · <?= htmlspecialchars($c['Description']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="history_tcode">Treatment</label>
                <select id="history_tcode" name="history_tcode" required>
                    <option value="">Select treatment</option>
                    <?php foreach ($treatments as $t): ?>
                        <option value="<?= (int)$t['TCode'] ?>">T-<?= (int)$t['TCode'] ?> · <?= htmlspecialchars($t['Description']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field field-fixed">
                <label>&nbsp;</label>
                <button class="btn btn-primary btn-submit" type="submit">Insert History</button>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
