<!DOCTYPE html>
<html>
    <head>
        <title>Electricity Calsulator</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    </head>
    <body class="container mt-5">
        <h2>Calculate</h2>

        <form method="post">
            <div class="form-group">
                <lable>Voltage [Voltage (V)]</lable>
                <input type="number" step="any" name="voltage" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Current [Ampere (A)]</label>
                <input type="number" step="any" name="ampere" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Current Rate(sen/kWh)</label>
                <input type="number" step="any" name="rate" class="form-control" required>
            </div>

            <button type="submit" name="calculate" class="btn btn-primary">Calculate</button>
        </form>
        
        <?php 
        function calculateElectricity($voltage, $ampere, $rate)
        {
            $power = $voltage * $ampere/1000;
            $rate = $_POST['rate'];

            echo "<h4 class='mt-4'>Power: " .round($power,5) . "kW</h4>";
            $rate= $rate/100;
            echo "<h4 class='mt-4'>Rate: " .number_format($rate,3) . "RM</h4>";

            echo "<table class='table table-bordered mt-3'>";
            echo "<tr>
                        <th>#</th>
                        <th>Hour</th>
                        <th>Energy (kWh)</th>
                        <th>TOTAL (RM)</th>
                  </tr>";

            for($hour = 1; $hour <= 24; $hour++)
                {
                    $energy = $power * $hour;
                    $total = $energy * $rate;
                    
                    echo "<tr>
                                <td>$hour</td>
                                <td>$hour</td>
                                <td>" . round($energy,5) . "</td>
                                <td>" . round($total,2) . "</td>
                          </tr>";
                }

                echo "</table>";
        }

        if(isset($_POST['calculate']))
            {
                $voltage = $_POST['voltage'];
                $ampere = $_POST['ampere'];
                $rate = $_POST['rate'];

                calculateElectricity($voltage, $ampere, $rate);
            }
        ?>
    </body>
</html>