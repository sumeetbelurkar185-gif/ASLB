<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Fetch active clutches
$clutches = $pdo->query("SELECT clutch_id FROM clutch WHERE status = 'Active' ORDER BY clutch_id ASC")->fetchAll();
?>
<link rel="stylesheet" href="../assets/css/global.css">

<style>
 /* =========================
   GLOBAL STYLES
========================= */

:root {
  --glass-bg: rgba(255, 255, 255, 0.22);
  --glass-border: rgba(255, 255, 255, 0.35);
  --text-dark: #2c2c2c;
  --primary: #667eea;
  --secondary: #764ba2;
}

* {
  box-sizing: border-box;
}

body {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

  background:
    linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url("../assets/img/system.jpg");

  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
  background-attachment: fixed;

  color: var(--text-dark);
  min-height: 100vh;
  margin: 0;
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
}

/* =========================
   PAGE HEADER
========================= */

.page-header {
  padding: 2rem 0;
}

.page-title {
  color: #fff;
  font-size: 2rem;
  font-weight: 700;
  text-align: center;
  text-shadow: 0 4px 10px rgba(0,0,0,0.4);
}

/* =========================
   CONTENT WRAPPER
========================= */

.content-wrapper {
  background: transparent;
  padding: 2rem 0;
}

/* =========================
   MAIN GLASS CARD
========================= */

.main-card {
  background: var(--glass-bg);

  backdrop-filter: blur(25px) saturate(180%);
  -webkit-backdrop-filter: blur(25px) saturate(180%);

  border-radius: 18px;
  border: 1px solid var(--glass-border);

  box-shadow:
    0 20px 40px rgba(0,0,0,0.35),
    inset 0 1px 1px rgba(255,255,255,0.25);

  overflow: hidden;
}

/* =========================
   CARD HEADER
========================= */

.card-header-custom {
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  color: #fff;
  padding: 1.5rem;
  font-weight: 700;
}

/* =========================
   CARD BODY
========================= */

.card-body-custom {
  padding: 2rem;
  background: transparent;
}

/* =========================
   FORM CONTROLS
========================= */

.form-group-enhanced {
  margin-bottom: 1.5rem;
}

.form-label-enhanced {
  font-size: 0.85rem;
  font-weight: 700;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  color: #333;
  margin-bottom: 0.5rem;
  display: block;
}

.form-control-enhanced {
  width: 100%;
  padding: 0.75rem 1rem;
  border-radius: 10px;
  border: 2px solid rgba(255,255,255,0.4);
  background: rgba(255,255,255,0.85);
  transition: 0.3s ease;
  font-size: 1rem;
}

.form-control-enhanced:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.3);
  background: #fff;
}

/* =========================
   EGGS GRID
========================= */

.eggs-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 1.5rem;
}

/* =========================
   EGG CARD (GLASS)
========================= */

.egg-card-enhanced {
  background: rgba(255,255,255,0.85);
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  transition: 0.4s ease;
  cursor: pointer;
  border: 2px solid transparent;
  overflow: hidden;
}

.egg-card-enhanced:hover {
  transform: translateY(-8px);
  border-color: var(--primary);
  box-shadow: 0 20px 40px rgba(0,0,0,0.35);
}

/* =========================
   EGG IMAGE SECTION
========================= */

.egg-image-container {
  height: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #ffecd2, #fcb69f);
}

/* =========================
   3D EGG
========================= */

.egg-3d {
  width: 80px;
  height: 100px;
  animation: eggFloat 3s ease-in-out infinite;
}

.egg-shell {
  width: 80px;
  height: 100px;
  border-radius: 50% / 60% 60% 40% 40%;
  background: linear-gradient(145deg, #fff8e7, #e8d5c4);
  box-shadow: inset -10px -10px 20px rgba(0,0,0,0.1),
              inset 10px 10px 20px rgba(255,255,255,0.8),
              0 8px 20px rgba(0,0,0,0.25);
}

/* =========================
   EGG INFO
========================= */

.egg-info {
  padding: 1.5rem;
  text-align: center;
}

.egg-id {
  font-size: 1.1rem;
  font-weight: 700;
}

.egg-date {
  font-size: 0.85rem;
  color: #666;
  margin-bottom: 1rem;
}

/* =========================
   STATUS BADGES
========================= */

.status-badge-enhanced {
  padding: 0.45rem 1.2rem;
  border-radius: 25px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  color: #fff;
}

.status-success { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.status-danger { background: linear-gradient(135deg, #fa709a, #fee140); }
.status-secondary { background: linear-gradient(135deg, #a8edea, #fed6e3); color:#333; }
.status-dark { background: linear-gradient(135deg, #434343, #000); }
.status-warning { background: linear-gradient(135deg, #f093fb, #f5576c); }

/* =========================
   EMPTY STATE
========================= */

.empty-state {
  text-align: center;
  padding: 3rem;
  color: #ddd;
}

.empty-state-icon {
  font-size: 4rem;
  opacity: 0.7;
  animation: eggFloat 3s ease-in-out infinite;
}

/* =========================
   MODAL
========================= */

.modal-content-enhanced {
  background: var(--glass-bg);
  backdrop-filter: blur(25px);
  border-radius: 15px;
  border: 1px solid var(--glass-border);
}

.modal-header-enhanced {
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  color: #fff;
  padding: 1.5rem;
}

.modal-body-enhanced {
  padding: 2rem;
}

/* =========================
   BUTTONS
========================= */

.btn-primary-enhanced {
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  color: #fff;
  border: none;
  padding: 0.7rem 2rem;
  border-radius: 25px;
  font-weight: 700;
  transition: 0.3s;
}

.btn-primary-enhanced:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(102,126,234,0.4);
}

/* =========================
   ANIMATIONS
========================= */

@keyframes eggFloat {
  0%,100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 768px) {
  .page-title {
    font-size: 1.5rem;
  }

  .card-body-custom {
    padding: 1.5rem;
  }

  .eggs-grid {
    grid-template-columns: 1fr;
  }
}

</style>

<div class="page-header">
  <div class="container">
    <div class="card animate-fade">
    <h1 class="page-title">
      <i class="fas fa-egg mr-2"></i>Update Egg Status
    </h1>
  </div>
</div>

<div class="content-wrapper">
  <div class="container">
    <div class="main-card">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-cogs mr-2"></i>Egg Status Management
        </h5>
      </div>
      <div class="card-body-custom">
        <div class="form-group-enhanced">
          <label class="form-label-enhanced">
            <i class="fas fa-layer-group mr-2"></i>Select Clutch ID
          </label>
          <select id="clutch_id" class="form-control-enhanced">
            <option value="">-- Select Clutch --</option>
            <?php foreach ($clutches as $cl): ?>
              <option value="<?= $cl['clutch_id'] ?>"><?= $cl['clutch_id'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div id="parentDetails" style="display:none;"></div>
        
        <div id="eggDisplay" class="eggs-grid"></div>
        
        <div id="emptyState" class="empty-state">
          <div class="empty-state-icon">
            <i class="fas fa-egg"></i>
          </div>
          <h5>Select a clutch to view eggs</h5>
          <p>Choose a clutch from the dropdown above to manage egg statuses</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Enhanced Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content modal-content-enhanced">
      <div class="modal-header modal-header-enhanced">
        <h5 class="modal-title modal-title-enhanced">
          <i class="fas fa-edit mr-2"></i>Update Egg Status
        </h5>
        <button type="button" class="btn-close-enhanced" data-dismiss="modal" aria-label="Close">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-body modal-body-enhanced">
        <form id="statusForm">
          <input type="hidden" id="modal_egg_id">
          <div class="form-group-enhanced">
            <label for="new_status" class="form-label-enhanced">
              <i class="fas fa-clipboard-check mr-2"></i>Select Status
            </label>
            <select id="new_status" class="form-control-enhanced" required>
              <option value="">-- Select Status --</option>
              <option value="Laid">Laid</option>
              <option value="Hatched">Hatched</option>
              <option value="Broken">Broken</option>
              <option value="Unfertile">Unfertile</option>
              <option value="Dead in Shell">Dead in Shell</option>
            </select>
          </div>
          <div class="form-group-enhanced">
            <label for="status_date" class="form-label-enhanced">
              <i class="fas fa-calendar-alt mr-2"></i>Status Date
            </label>
            <input type="date" id="status_date" class="form-control-enhanced" max="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-primary-enhanced">
              <i class="fas fa-save mr-2"></i>Update Status
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
<script src="../assets/js/jquery.min.js"></script>
<script>
$(document).ready(function () {
  let selectedClutch = '';

  // Initially show empty state
  $('#eggDisplay').hide();
  $('#emptyState').show();

  $('#clutch_id').change(function () {
    selectedClutch = $(this).val();
    if (!selectedClutch) {
      $('#eggDisplay').html('').hide();
      $('#parentDetails').hide();
      $('#emptyState').show();
      return;
    }

    $('#emptyState').hide();
    $('#eggDisplay').show();

    $.post('../ajax/get_clutch_eggs.php', { clutch_id: selectedClutch }, function (res) {
      if (res.status === 'success') {
        const p = res.parents;
        const parentHtml = `
          <div class='parent-info-card'>
            <div class='parent-info-title'>
              <i class='fas fa-heart mr-2'></i>Parent Information
            </div>
            <div class='parent-detail'>
              <span class='parent-label'>
                <i class='fas fa-male mr-2'></i>Father:
              </span>
              <span class='parent-value'>
                ${p.father.bird_id} (${p.father.species_name}, ${p.father.ring_number})
              </span>
            </div>
            <div class='parent-detail'>
              <span class='parent-label'>
                <i class='fas fa-female mr-2'></i>Mother:
              </span>
              <span class='parent-value'>
                ${p.mother.bird_id} (${p.mother.species_name}, ${p.mother.ring_number})
              </span>
            </div>
          </div>`;
        $('#parentDetails').html(parentHtml).show();

        let eggHtml = '';
        res.eggs.forEach(e => {
          eggHtml += `
            <div class="egg-card-enhanced" data-egg-id="${e.egg_id}" data-status="${e.status}">
              <div class="egg-image-container">
                <div class="egg-3d">
                  <div class="egg-glow"></div>
                  <div class="egg-shell">
                    <div class="egg-texture"></div>
                    <div class="egg-shine"></div>
                    <div class="egg-spots">
                      <div class="egg-spot"></div>
                      <div class="egg-spot"></div>
                      <div class="egg-spot"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="egg-info">
                <div class="egg-id">${e.egg_id}</div>
                <div class="egg-date">
                  <i class="far fa-calendar mr-1"></i>
                  Laid: ${formatDate(e.laid_date)}
                </div>
                <span class="status-badge-enhanced status-${statusColor(e.status)}" id="badge_${e.egg_id}">
                  ${e.status}
                </span>
              </div>
            </div>
          `;
        });
        $('#eggDisplay').html(eggHtml);
      } else {
        $('#eggDisplay').html(`
          <div class="col-12">
            <div class="alert alert-warning text-center">
              <i class="fas fa-exclamation-triangle mr-2"></i>
              ${res.message}
            </div>
          </div>
        `);
        $('#parentDetails').hide();
      }
    }, 'json');
  });

  $(document).on('click', '.egg-card-enhanced', function () {
    const eggId = $(this).data('egg-id');
    $('#modal_egg_id').val(eggId);
    $('#new_status').val('');
    $('#status_date').val(new Date().toISOString().split('T')[0]);
    $('#statusModal').modal('show');
  });

  $('#statusForm').submit(function (e) {
    e.preventDefault();
    const eggId = $('#modal_egg_id').val();
    const newStatus = $('#new_status').val();
    const statusDate = $('#status_date').val();
    if (!newStatus || !statusDate) return;

    // Add loading state
    const submitBtn = $(this).find('button[type="submit"]');
    const originalText = submitBtn.html();
    submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Updating...').prop('disabled', true);

    $.post('../ajax/update_egg_status.php', {
      egg_id: eggId,
      status: newStatus,
      status_date: statusDate
    }, function (res) {
      submitBtn.html(originalText).prop('disabled', false);
      
      if (res.status === 'success') {
        $('#badge_' + eggId)
          .text(newStatus)
          .removeClass()
          .addClass('status-badge-enhanced status-' + statusColor(newStatus));
        
        // Update egg card data-status attribute for styling
        $(`.egg-card-enhanced[data-egg-id="${eggId}"]`).attr('data-status', newStatus);
          
        $('#statusModal').modal('hide');
        
        // Show success message
        $('body').append(`
          <div class="alert alert-success alert-dismissible fade show position-fixed" 
               style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <i class="fas fa-check-circle mr-2"></i>
            Egg status updated successfully!
            <button type="button" class="close" data-dismiss="alert">
              <span>&times;</span>
            </button>
          </div>
        `);
        
        setTimeout(() => {
          $('.alert').fadeOut();
        }, 3000);
      } else {
        alert('Update failed: ' + res.message);
      }
    }, 'json');
  });

  function statusColor(status) {
    switch (status) {
      case 'Hatched': return 'success';
      case 'Broken': return 'danger';
      case 'Unfertile': return 'secondary';
      case 'Dead in Shell': return 'dark';
      default: return 'warning';
    }
  }

  function formatDate(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-GB');
  }
});
</script>