<div class="grafico">
    <h2 class="subtitulo fmuli fazul">Grafico de downloads</h2>
    <div class="row-fluid">
        <div class="span12">
            <canvas id="canvas" height="100"></canvas>
        </div>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <h2 class="subtitulo fmuli fazul">Informações gerais</h2>
    </div>
</div>
<div class="row-fluid">

    <div class="span4 well well alert-info">
        <h2>Arquivos</h2>
        <p><strong><?= $total_arquivos ?></strong> Arquivos <br /><strong><?= $total_pastas ?></strong> Pastas</p>
        <p><a class="btn" href="<?= site_url('dashboard/arquivos') ?>">Mais detalhes &raquo;</a></p>
    </div><!--/span-->
    <div class="span4 well well alert-success">
        <h2>Clientes</h2>
        <p><strong><?= $total_clientes ?></strong> Clientes<br /><strong><?= $total_administradores ?></strong> Administradores </p>
        <p><a class="btn" href="<?= site_url('dashboard/usuarios') ?>">Mais detalhes &raquo;</a></p>
    </div><!--/span-->
    <div class="span4 well well alert-error">
        <h2>Downloads</h2>
        <p><strong><?= $total_downloads_mes ?></strong> downloads esse mês <br /><strong><?= $total_downloads ?></strong> downloads no total</p>
        <p><a class="btn" href="<?= site_url('dashboard/downloads') ?>">Mais detalhes &raquo;</a></p>
    </div><!--/span-->

</div><!--/row-->
<script>

    var lineChartData = {
        labels: [<?= $meses ?>],
        datasets: [
            {
                label: "Downloads",
                fillColor: "rgba(151,187,205,0.2)",
                strokeColor: "rgba(151,187,205,1)",
                pointColor: "rgba(151,187,205,1)",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(151,187,205,1)",
                data: [<?= $downloads ?>]
            }
        ]

    }

    window.onload = function () {
        var ctx = document.getElementById("canvas").getContext("2d");
        window.myLine = new Chart(ctx).Line(lineChartData, {
            responsive: true
        });
    }


</script>