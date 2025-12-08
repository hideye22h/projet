<?php
// Assurez-vous que $reclamations, $statusData, $categoryData, $catStats, $user sont passés depuis le controller
?>

<!-- === En-tête === -->
<div style="background: linear-gradient(90deg, #6dd5fa, #2980b9); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom:30px;">
    <div style="display:flex; align-items:center; gap:15px;">
        <img src="images/logo.png" alt="Logo" style="width:50px; height:50px; border-radius:50%;">
        <h1 style="margin:0;">Dashboard Gestionnaire</h1>
    </div>
    <div style="display:flex; align-items:center; gap:20px;">
        <!-- Notification Area -->
            <a href="index.php?page=reclamations&statut=En%20attente&is_seen=0" style="text-decoration:none;">
                <div style="position: relative; cursor: pointer;" title="Notifications">
                    <span style="font-size: 24px;">🔔</span>
                    <?php if (isset($catStats['en_attente']) && $catStats['en_attente'] > 0): ?>
                        <span style="position: absolute; top: -5px; right: -5px; background: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px; font-weight: bold;">
                            <?= $catStats['en_attente'] ?>
                        </span>
                    <?php endif; ?>
                </div>
            </a>
        
        <span style="font-size:18px;">Bonjour, <?= htmlspecialchars($user['nom']) ?> !</span>
    </div>
</div>

<div style="display:flex; justify-content:center; margin-bottom:30px;">
    <div style="background-color:#3498db; color:#fff; padding:15px; border-radius:10px; flex:0 0 auto; min-width:190px; text-align:center; box-shadow:0 7px 9px rgba(0,0,0,0.1);">
        <h4>Total réclamations</h4>
        <p style="font-size:24px; margin:5px 0;"><?= $catStats['total'] ?? 0 ?></p>
    </div>
</div>

<!-- === Graphiques === -->

<div class="row" style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center; margin-bottom:40px;">
    <div style="flex:1; min-width:400px; max-width:500px; background:#fff; padding:20px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.1);">
        <h3 style="text-align:center;">Répartition par statut</h3>
        <div style="width:100%; height:400px;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
    <div style="flex:1; min-width:400px; max-width:600px; background:#fff; padding:20px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.1);">
        <h3 style="text-align:center;">Répartition par catégorie</h3>
        <div style="width:100%; height:400px;">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>



<!-- === Chart.js === -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type:'pie',
    data:{
        labels: <?= json_encode(array_column($statusData,'statut')) ?>,
        datasets:[{
            data: <?= json_encode(array_column($statusData,'total')) ?>,
            backgroundColor:['#f39c12','#3498db','#2ecc71','#e74c3c','#9b59b6']
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false
    }
});

const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(categoryCtx,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_column($categoryData,'categorie')) ?>,
        datasets:[{
            label:'Nombre de réclamations',
            data: <?= json_encode(array_column($categoryData,'total')) ?>,
            backgroundColor:'#3498db'
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            y:{ beginAtZero:true }
        }
    }
});
</script>
