<?php require_once __DIR__ . '/auth.php';

$incidents = $pdo->query('SELECT IncidentID, IncidentName, IncidentType, Location, StartDate, Status FROM incidents ORDER BY StartDate DESC')->fetchAll();
$reliefcentres = $pdo->query('SELECT IncidentID, CentreName, Location, Capacity, IncidentID_FK FROM reliefcentres ORDER BY CentreName')->fetchAll();
$resources = $pdo->query('SELECT ResourceID, ResourceType, Quantity, CentreID, LastUpdated FROM resources ORDER BY LastUpdated DESC, ResourceID')->fetchAll();
$volunteers = $pdo->query('SELECT VolunteerID, FirstName, LastName, Email, Phone, SkillSet, RegisteredDate, Status FROM volunteers ORDER BY RegisteredDate DESC')->fetchAll();
$volunteer_assignments = $pdo->query('SELECT AssignmentID, VolunteerID, IncidentID, RoleAssigned, AssignmentDate FROM volunteer_assignments ORDER BY AssignmentDate DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gift of the Givers — Operations Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand mb-0 h1">GOTG <small class="text-white-50 fs-6">Operations Dashboard</small></span>
  <div class="d-flex align-items-center gap-3 text-white-50 small">
    <span><span class="badge bg-success">&nbsp;</span> Live data feed — MySQL</span>
    <span id="clock"></span>
    <span class="text-white">Admin: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    <a class="btn btn-outline-warning btn-sm" href="public.php">Public site</a>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 bg-light border-end vh-100 pt-3">
      <div class="text-uppercase text-muted small px-3 mb-2">Records</div>
      <div class="list-group list-group-flush" id="nav-list">
        <a href="#" class="list-group-item list-group-item-action active" data-view="overview">Overview</a>
        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-view="incidents">Incidents <span class="badge bg-secondary rounded-pill" id="c-incidents"></span></a>
        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-view="centres">Relief Centres <span class="badge bg-secondary rounded-pill" id="c-centres"></span></a>
        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-view="resources">Resources <span class="badge bg-secondary rounded-pill" id="c-resources"></span></a>
        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-view="volunteers">Volunteers <span class="badge bg-secondary rounded-pill" id="c-volunteers"></span></a>
        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-view="assignments">Assignments <span class="badge bg-secondary rounded-pill" id="c-assignments"></span></a>
      </div>
    </div>

    <div class="col-md-10 py-4" id="main"></div>
  </div>
</div>

<script>
/* ===================== LIVE DATABASE DATA ===================== */
const incidents = <?php echo json_encode($incidents, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const reliefcentres = <?php echo json_encode($reliefcentres, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const resources = <?php echo json_encode($resources, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const volunteers = <?php echo json_encode($volunteers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const volunteer_assignments = <?php echo json_encode($volunteer_assignments, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

/* ===================== HELPERS ===================== */
function badgeClass(s){
  const map = {active:'danger', monitoring:'warning', resolved:'success', available:'success', deployed:'warning', training:'secondary'};
  return 'badge bg-' + (map[s.toLowerCase()] || 'secondary');
}
function fmtDate(d){
  return new Date(d+"T00:00:00").toLocaleDateString('en-ZA',{day:'2-digit',month:'short',year:'numeric'});
}
function incidentCode(id){
  return "GOTG-2026-" + String(id).padStart(3,'0');
}

document.getElementById('c-incidents').textContent = incidents.length;
document.getElementById('c-centres').textContent = reliefcentres.length;
document.getElementById('c-resources').textContent = resources.length;
document.getElementById('c-volunteers').textContent = volunteers.length;
document.getElementById('c-assignments').textContent = volunteer_assignments.length;

/* ===================== CLOCK ===================== */
function tickClock(){
  const now = new Date();
  document.getElementById('clock').textContent = now.toLocaleString('en-ZA',{
    hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false
  }) + " SAST";
}
tickClock();
setInterval(tickClock,1000);

/* ===================== VIEWS ===================== */
function renderOverview(){
  const activeCount = incidents.filter(i=>i.Status==="Active").length;
  const totalVolunteers = volunteers.length;
  const totalCapacity = reliefcentres.reduce((a,c)=>a+c.Capacity,0);

  const recentIncidents = [...incidents].sort((a,b)=> new Date(b.StartDate)-new Date(a.StartDate)).slice(0,6);

  return `
    <h2 class="h3">Overview</h2>
    <p class="text-muted">Cross-table snapshot — incidents, relief centres, resources, volunteers and assignments at a glance.</p>

    <div class="row row-cols-1 row-cols-md-4 g-3 mb-4">
      <div class="col"><div class="card text-bg-dark border-danger border-top border-3"><div class="card-body">
        <div class="fs-2 fw-bold">${activeCount}</div><div class="small text-white-50 text-uppercase">Active Incidents</div>
      </div></div></div>
      <div class="col"><div class="card text-bg-dark border-info border-top border-3"><div class="card-body">
        <div class="fs-2 fw-bold">${reliefcentres.length}</div><div class="small text-white-50 text-uppercase">Relief Centres Open</div>
      </div></div></div>
      <div class="col"><div class="card text-bg-dark border-warning border-top border-3"><div class="card-body">
        <div class="fs-2 fw-bold">${totalVolunteers}</div><div class="small text-white-50 text-uppercase">Registered Volunteers</div>
      </div></div></div>
      <div class="col"><div class="card text-bg-dark border-secondary border-top border-3"><div class="card-body">
        <div class="fs-2 fw-bold">${totalCapacity.toLocaleString()}</div><div class="small text-white-50 text-uppercase">Total Centre Capacity</div>
      </div></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-baseline border-bottom pb-2 mb-2">
      <h3 class="h5 mb-0">Dispatch Log</h3>
      <span class="text-muted small">Most recent incidents, by start date</span>
    </div>
    <table class="table table-hover align-middle mb-4">
      <thead class="table-light">
        <tr><th>Code</th><th>Incident</th><th>Type</th><th>Location</th><th>Start</th><th>Status</th></tr>
      </thead>
      <tbody>
        ${recentIncidents.map(i=>`
          <tr>
            <td><code>${incidentCode(i.IncidentID)}</code></td>
            <td>${i.IncidentName}</td>
            <td>${i.IncidentType}</td>
            <td>${i.Location}</td>
            <td><code>${fmtDate(i.StartDate)}</code></td>
            <td><span class="${badgeClass(i.Status)}">${i.Status}</span></td>
          </tr>`).join('')}
      </tbody>
    </table>

    <div class="row g-3 mb-4">
      <div class="col-md-7">
        <div class="card"><div class="card-body">
          <h4 class="h6 text-uppercase">Resource Levels</h4>
          ${resources.slice(0,6).map(r=>{
            const pct = Math.min(100, Math.round((r.Quantity / 12000) * 100));
            return `
            <div class="d-flex align-items-center gap-3 py-2 border-bottom">
              <div class="flex-grow-1">${r.ResourceType}</div>
              <div class="progress flex-shrink-0" style="width:100px;height:6px;"><div class="progress-bar" style="width:${pct}%"></div></div>
              <div class="text-muted small" style="width:70px;text-align:right;">${r.Quantity.toLocaleString()}</div>
            </div>`;
          }).join('')}
        </div></div>
      </div>
      <div class="col-md-5">
        <div class="card"><div class="card-body">
          <h4 class="h6 text-uppercase">Relief Centres</h4>
          ${reliefcentres.map(c=>`
            <div class="py-2 border-bottom">
              <div class="fw-semibold">${c.CentreName}</div>
              <div class="text-muted small">${c.Location} &middot; Capacity ${c.Capacity} &middot; ${incidentCode(c.IncidentID_FK)}</div>
            </div>`).join('')}
        </div></div>
      </div>
    </div>

    <footer class="text-muted small border-top pt-3">Live data loaded directly from MySQL database <strong>gift_of_the_givers</strong>.</footer>
  `;
}

function renderIncidents(){
  return `
    <h2 class="h3">Incidents</h2>
    <p class="text-muted">All logged incidents.</p>
    <table class="table table-striped table-hover align-middle">
      <thead class="table-light"><tr><th>Code</th><th>Name</th><th>Type</th><th>Location</th><th>Start Date</th><th>Status</th></tr></thead>
      <tbody>
        ${incidents.map(i=>`
          <tr>
            <td><code>${incidentCode(i.IncidentID)}</code></td>
            <td>${i.IncidentName}</td>
            <td>${i.IncidentType}</td>
            <td>${i.Location}</td>
            <td><code>${fmtDate(i.StartDate)}</code></td>
            <td><span class="${badgeClass(i.Status)}">${i.Status}</span></td>
          </tr>`).join('')}
      </tbody>
    </table>
  `;
}

function renderCentres(){
  return `
    <h2 class="h3">Relief Centres</h2>
    <p class="text-muted">Distribution hubs, shelters and field stations linked to incidents.</p>
    <table class="table table-striped table-hover align-middle">
      <thead class="table-light"><tr><th>Centre</th><th>Location</th><th>Capacity</th><th>Linked Incident</th></tr></thead>
      <tbody>
        ${reliefcentres.map(c=>`
          <tr>
            <td>${c.CentreName}</td>
            <td>${c.Location}</td>
            <td><code>${c.Capacity}</code></td>
            <td><code>${incidentCode(c.IncidentID_FK)}</code></td>
          </tr>`).join('')}
      </tbody>
    </table>
  `;
}

function renderResources(){
  return `
    <h2 class="h3">Resources</h2>
    <p class="text-muted">Stock levels by relief centre.</p>
    <table class="table table-striped table-hover align-middle">
      <thead class="table-light"><tr><th>Type</th><th>Quantity</th><th>Centre ID</th><th>Last Updated</th></tr></thead>
      <tbody>
        ${resources.map(r=>`
          <tr>
            <td>${r.ResourceType}</td>
            <td><code>${r.Quantity.toLocaleString()}</code></td>
            <td><code>${r.CentreID}</code></td>
            <td><code>${fmtDate(r.LastUpdated)}</code></td>
          </tr>`).join('')}
      </tbody>
    </table>
  `;
}

function renderVolunteers(){
  return `
    <h2 class="h3">Volunteers</h2>
    <p class="text-muted">Registered field volunteers and their skills.</p>
    <table class="table table-striped table-hover align-middle">
      <thead class="table-light"><tr><th>Name</th><th>Contact</th><th>Skill Set</th><th>Registered</th><th>Status</th></tr></thead>
      <tbody>
        ${volunteers.map(v=>`
          <tr>
            <td>${v.FirstName} ${v.LastName}</td>
            <td><code>${v.Phone}</code></td>
            <td>${v.SkillSet}</td>
            <td><code>${fmtDate(v.RegisteredDate)}</code></td>
            <td><span class="${badgeClass(v.Status)}">${v.Status}</span></td>
          </tr>`).join('')}
      </tbody>
    </table>
  `;
}

function renderAssignments(){
  return `
    <h2 class="h3">Volunteer Assignments</h2>
    <p class="text-muted">Which volunteers are deployed to which incidents, and in what role.</p>
    <table class="table table-striped table-hover align-middle">
      <thead class="table-light"><tr><th>Volunteer</th><th>Incident</th><th>Role</th><th>Assigned</th></tr></thead>
      <tbody>
        ${volunteer_assignments.map(a=>{
          const v = volunteers.find(v=>v.VolunteerID===a.VolunteerID);
          const i = incidents.find(i=>i.IncidentID===a.IncidentID);
          return `
          <tr>
            <td>${v ? v.FirstName+" "+v.LastName : "—"}</td>
            <td>${i ? i.IncidentName : "—"}</td>
            <td>${a.RoleAssigned}</td>
            <td><code>${fmtDate(a.AssignmentDate)}</code></td>
          </tr>`;
        }).join('')}
      </tbody>
    </table>
  `;
}

const views = {
  overview: renderOverview,
  incidents: renderIncidents,
  centres: renderCentres,
  resources: renderResources,
  volunteers: renderVolunteers,
  assignments: renderAssignments,
};

function showView(name){
  document.getElementById('main').innerHTML = views[name]();
  document.querySelectorAll('#nav-list a').forEach(el=>{
    el.classList.toggle('active', el.dataset.view === name);
  });
}

document.querySelectorAll('#nav-list a').forEach(el=>{
  el.addEventListener('click', (e)=>{ e.preventDefault(); showView(el.dataset.view); });
});

showView('overview');
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
