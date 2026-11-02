<?php
require_once __DIR__ . '/db.php';

$incidents = $pdo->query("SELECT IncidentID, IncidentName, IncidentType, Location, StartDate, Status FROM incidents ORDER BY StartDate DESC")->fetchAll();
$reliefcentres = $pdo->query("SELECT IncidentID, CentreName, Location, Capacity, IncidentID_FK FROM reliefcentres ORDER BY CentreName")->fetchAll();

$volunteerMessage = '';
$volunteerError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_volunteer'])) {
    $firstName = trim(isset($_POST['fname']) ? $_POST['fname'] : '');
    $lastName = trim(isset($_POST['lname']) ? $_POST['lname'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $phone = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $skills = trim(isset($_POST['skills']) ? $_POST['skills'] : '');

    if ($firstName === '' || $lastName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $skills === '') {
        $volunteerError = 'Please complete all required fields with a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO volunteers (FirstName, LastName, Email, Phone, SkillSet, RegisteredDate, Status) VALUES (?, ?, ?, ?, ?, NOW(), 'Available')");
        $stmt->execute(array($firstName, $lastName, $email, $phone, $skills));
        $volunteerMessage = 'Thanks — your registration has been recorded. A coordinator will contact you within 2–3 working days.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gift of the Givers — Current Response Efforts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand mb-0 h1">Gift of the Givers</span>
  <div class="d-flex align-items-center gap-3">
    <a class="nav-link d-none d-md-inline text-white-50" href="#incidents">Current Response</a>
    <a class="nav-link d-none d-md-inline text-white-50" href="#centres">Relief Centres</a>
    <a class="nav-link d-none d-md-inline text-white-50" href="#volunteer">Volunteer</a>
    <a class="btn btn-outline-light btn-sm" href="login.php">Admin login &rarr;</a>
  </div>
</nav>

<div class="bg-dark text-white py-5 px-3">
  <div class="container">
    <div class="text-warning text-uppercase small mb-2">Live response status</div>
    <h1 class="display-5 fw-bold">Where we're responding right now</h1>
    <p class="text-white-50 fs-5 col-lg-6">Track active relief efforts, find your nearest relief centre, and sign up to volunteer where help is needed most.</p>
    <div class="row g-4 mt-2" id="hero-stats"></div>
  </div>
</div>

<div class="container py-5" id="incidents">
  <div class="text-info text-uppercase small mb-1">Response Status</div>
  <h2>Current Incidents</h2>
  <p class="text-muted col-lg-7">An overview of the disasters and emergencies we're actively responding to, monitoring, or have resolved.</p>
  <div class="row row-cols-1 row-cols-md-3 g-3" id="incident-grid"></div>
</div>

<div class="container py-4" id="centres">
  <div class="text-info text-uppercase small mb-1">Find Help Nearby</div>
  <h2>Relief Centres</h2>
  <p class="text-muted col-lg-7">Distribution hubs and shelters currently operating, with capacity in use.</p>
  <div class="row row-cols-1 row-cols-md-3 g-3" id="centre-grid"></div>
</div>

<div class="container py-5" id="volunteer">
  <div class="bg-dark text-white rounded p-4 p-md-5">
    <div class="text-warning text-uppercase small mb-1">Join The Response</div>
    <h2>Sign Up To Volunteer</h2>
    <p class="text-white-50 col-lg-7">Tell us what you can offer. We'll match you to a relief centre or incident based on your skills and availability.</p>

    <form id="volunteer-form" method="post" action="public.php#volunteer">
      <input type="hidden" name="register_volunteer" value="1">
      <div class="row g-3 mt-2">
        <div class="col-md-6">
          <label for="fname" class="form-label">First name</label>
          <input type="text" id="fname" name="fname" class="form-control" required placeholder="Naledi">
        </div>
        <div class="col-md-6">
          <label for="lname" class="form-label">Last name</label>
          <input type="text" id="lname" name="lname" class="form-control" required placeholder="Khumalo">
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.org">
        </div>
        <div class="col-md-6">
          <label for="phone" class="form-label">Phone</label>
          <input type="tel" id="phone" name="phone" class="form-control" required placeholder="082 555 0134">
        </div>
        <div class="col-12">
          <label for="skills" class="form-label">Skills you can offer</label>
          <input type="text" id="skills" name="skills" class="form-control" required placeholder="e.g. Logistics, First Aid, Driving, Translation">
        </div>
        <div class="col-12">
          <label for="notes" class="form-label">Anything else we should know?</label>
          <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Availability, past experience, preferred region..."></textarea>
        </div>
      </div>
      <button type="submit" class="btn btn-warning mt-4">Register as a volunteer</button>
      <?php if ($volunteerMessage): ?><div class="alert alert-success mt-3"><?php echo htmlspecialchars($volunteerMessage); ?></div><?php endif; ?>
      <?php if ($volunteerError): ?><div class="alert alert-danger mt-3"><?php echo htmlspecialchars($volunteerError); ?></div><?php endif; ?>
    </form>
  </div>
</div>

<div class="container pb-5">
  <hr>
  <p class="text-muted small">Gift of the Givers — Public response overview. Data is loaded from the Gift of the Givers MySQL database.</p>
</div>

<script>
/* ===================== LIVE DATABASE DATA ===================== */
const incidents = <?php echo json_encode($incidents, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const reliefcentres = <?php echo json_encode($reliefcentres, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

function badgeClass(s){
  const map = {active:'danger', monitoring:'warning', resolved:'success'};
  return 'badge bg-' + (map[s.toLowerCase()] || 'secondary');
}
function borderClass(s){
  const map = {active:'danger', monitoring:'warning', resolved:'success'};
  return 'border-' + (map[s.toLowerCase()] || 'secondary');
}
function incidentCode(id){ return "GOTG-2026-" + String(id).padStart(3,'0'); }
function fmtDate(d){ return new Date(d+"T00:00:00").toLocaleDateString('en-ZA',{day:'2-digit',month:'short',year:'numeric'}); }

/* Hero stats */
const activeCount = incidents.filter(i=>i.Status==="Active").length;
document.getElementById('hero-stats').innerHTML = `
  <div class="col-auto"><div class="fs-2 fw-bold text-warning">${activeCount}</div><div class="text-white-50 small text-uppercase">Active responses</div></div>
  <div class="col-auto"><div class="fs-2 fw-bold text-warning">${reliefcentres.length}</div><div class="text-white-50 small text-uppercase">Relief centres open</div></div>
  <div class="col-auto"><div class="fs-2 fw-bold text-warning">${reliefcentres.reduce((a,c)=>a+c.Capacity,0).toLocaleString()}</div><div class="text-white-50 small text-uppercase">People we can support</div></div>
`;

/* Incident cards */
document.getElementById('incident-grid').innerHTML = incidents.map(i=>`
  <div class="col">
    <div class="card h-100 border-start border-4 ${borderClass(i.Status)}">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <h3 class="h5">${i.IncidentName}</h3>
          <span class="${badgeClass(i.Status)}">${i.Status}</span>
        </div>
        <div class="text-muted small">${i.Location} &middot; ${i.IncidentType}</div>
        <div class="text-muted small mt-2"><code>${incidentCode(i.IncidentID)}</code> &middot; Since ${fmtDate(i.StartDate)}</div>
      </div>
    </div>
  </div>
`).join('');

/* Centre cards */
document.getElementById('centre-grid').innerHTML = reliefcentres.map(c=>{
  return `
  <div class="col">
    <div class="card h-100 bg-light">
      <div class="card-body">
        <h4 class="h6 fw-bold">${c.CentreName}</h4>
        <div class="text-muted small">${c.Location}</div>
        <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-info" style="width:100%"></div></div>
        <div class="text-muted small mt-2">Capacity: ${c.Capacity}</div>
      </div>
    </div>
  </div>`;
}).join('');

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
