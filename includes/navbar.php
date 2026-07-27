
<?php
require_once __DIR__ . '/../auth/auth_check.php';
?>

<style>

/* NAVBAR LINK STYLE */

.aslb-navbar ul li a {
    transition: all 0.3s ease;
    padding: 8px 12px;
    border-radius: 6px;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}

.aslb-navbar ul li a:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

/* USER DROPDOWN */

.aslb-user-dropdown,
.aslb-user-dropdown span,
.aslb-user-dropdown a {
    color: #ffffff !important;
    font-weight: 500;
}

.aslb-user-dropdown i {
    color: #ffffff !important;
}

.aslb-user-dropdown:hover span,
.aslb-user-dropdown:hover i {
    color: #ffd369 !important;
}

.aslb-dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 10px);
    min-width: 190px;
    background: rgba(40, 40, 40, 0.95);
    backdrop-filter: blur(12px);
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.35);
    z-index: 9999;
}

.aslb-user-dropdown.active .aslb-dropdown-menu {
    display: block;
}

.aslb-dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    font-size: 14px;
    text-decoration: none;
    color: #f1f1f1;
}

.aslb-dropdown-item:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #ffd369;
}

.aslb-dropdown-item.danger {
    color: #ff6b6b;
}

.aslb-dropdown-divider {
    height: 1px;
    background: rgba(255,255,255,0.15);
    margin: 6px 0;
}


/* QUICK ACTION SLIDER */

.quick-actions-panel{
position:fixed;
top:0;
right:-320px;
width:320px;
height:100%;
background:rgba(20,20,20,0.95);
backdrop-filter:blur(12px);
padding:20px;
transition:0.4s;
z-index:9999;
box-shadow:-5px 0 20px rgba(0,0,0,0.5);
}

.quick-actions-panel.open{
right:0;
}

.quick-header{
display:flex;
justify-content:space-between;
align-items:center;
color:white;
margin-bottom:20px;
}

.quick-actions-panel ul{
list-style:none;
padding:0;
}

.quick-actions-panel ul li{
margin-bottom:12px;
}

.quick-actions-panel ul li a{
color:white;
text-decoration:none;
padding:10px;
display:block;
border-radius:8px;
font-weight:500;
transition:0.3s;
}

.quick-actions-panel ul li a:hover{
background:rgba(255,255,255,0.1);
}

</style>


<!-- NAVBAR -->

<nav class="aslb-navbar"
style="display:flex;justify-content:space-between;align-items:center;background:rgba(255,255,255,0.15);backdrop-filter:blur(10px);padding:12px 25px;font-family:'Poppins',sans-serif;position:sticky;top:0;z-index:999;box-shadow:0 4px 12px rgba(0,0,0,0.2);">

<ul style="display:flex; gap:18px; list-style:none; margin:0; padding:0;">

<li><a href="/ASLB/includes/about.php">BREEDX</a></li>

<li><a href="/ASLB/includes/about.php">About</a></li>

<li><a href="/ASLB/includes/gallery.php">Bird Gallery</a></li>

<li><a href="/ASLB/index2.php">System Overview</a></li>

<li><a href="/ASLB/includes/bird_family_tree.php">Family Tree</a></li>

<!-- QUICK ACTION BUTTON -->

<li>
<a href="javascript:void(0);" onclick="openQuickActions()"> Quick Actions</a>
</li>

</ul>


<!-- USER DROPDOWN -->

<div class="aslb-user-dropdown" id="userDropdown">

<div class="aslb-user-btn" onclick="toggleUserDropdown()">

<i class="fas fa-user"></i>

<span><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>

<i class="fas fa-chevron-down"></i>

</div>

<div class="aslb-dropdown-menu">

<a href="/ASLB/auth/profile.php" class="aslb-dropdown-item">
<i class="fas fa-user-edit"></i> My Profile
</a>

<a href="/ASLB/auth/change_password.php" class="aslb-dropdown-item">
<i class="fas fa-shield-alt"></i> Change Password
</a>

<div class="aslb-dropdown-divider"></div>

<a href="/ASLB/auth/logout.php" class="aslb-dropdown-item danger">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

</div>

</div>

</nav>


<!-- QUICK ACTION SLIDER -->

<div id="quickActionsPanel" class="quick-actions-panel">

<div class="quick-header">
<h3>Quick Actions</h3>
<span onclick="closeQuickActions()" style="cursor:pointer;font-size:20px;">✖</span>
</div>

<ul>

<li><a href="../forms/form_bird_purchase.php">
<i class="fas fa-shopping-cart"></i> Purchased Bird
</a></li>

<li><a href="../forms/form_register_hatched_bird.php">
<i class="fas fa-baby"></i> Hatched Bird
</a></li>

<li><a href="/ASLB/forms/form_create_clutch.php">
<i class="fas fa-layer-group"></i> Create Breeding Pair
</a></li>

<li><a href="/ASLB/forms/form_add_egg.php">
<i class="fas fa-egg"></i> Add Egg Laying Details
</a></li>

<li><a href="/ASLB/forms/form_update_egg_status.php">
<i class="fas fa-baby"></i> Update Hatching Details
</a></li>

<li><a href="/ASLB/forms/form_food_stock.php">
<i class="fas fa-seedling"></i> Feed Stock
</a></li>

<li><a href="/ASLB/forms/form_bird_sale.php">
<i class="fas fa-handshake"></i> Bird Sale
</a></li>

<li><a href="/ASLB/forms/form_bird_dead.php">
<i class="fas fa-heart-broken"></i> Bird Mortality
</a></li>

</ul>

</div>


<script>

function openQuickActions(){
document.getElementById("quickActionsPanel").classList.add("open");
}

function closeQuickActions(){
document.getElementById("quickActionsPanel").classList.remove("open");
}

function toggleUserDropdown(){
document.getElementById('userDropdown').classList.toggle('active');
}

document.addEventListener('click', function(e){
if(!document.getElementById('userDropdown').contains(e.target)){
document.getElementById('userDropdown').classList.remove('active');
}
});

</script>

