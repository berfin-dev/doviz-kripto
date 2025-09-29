<?php
include 'config.php';

$response = file_get_contents(API_URL);
$data = json_decode($response, true);

if (!$data || !isset($data['conversion_rates'])) {
    echo "Veri alınamadı!";
    exit;
}
$currencies = ['EUR', 'GBP', 'TRY', 'JPY', 'BTC'];
// BTC verisini CoinGecko API'den çekiyoruz
$btcApiUrl = "https://api.coingecko.com/api/v3/simple/price?ids=bitcoin&vs_currencies=usd";
$btcResponse = file_get_contents($btcApiUrl);
$btcData = json_decode($btcResponse, true);
$btcPrice = isset($btcData['bitcoin']['usd']) ? $btcData['bitcoin']['usd'] : 'Veri Yok';


if ($data && isset($data['conversion_rates'])) {
    $currencies = ['EUR', 'GBP', 'TRY', 'JPY', 'BTC'];
    $selectedRates = [];
    foreach ($currencies as $currency) {
        if (isset($data['conversion_rates'][$currency])) {
            $selectedRates[$currency] = $data['conversion_rates'][$currency];
        } else {
            
            $selectedRates[$currency] = 'Veri Yok';
        }
    }
} else {
    echo "Veri alınamadı!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Döviz ve Kripto Takip</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h2>Güncel Döviz ve Kripto Para Kurları</h2> 
<h3>Döviz Hesaplama</h3>
    <div class="container">        
<form id="currency-converter">
    <input type="number" id="amount" placeholder="Miktar" required>
    <select id="from-currency">
        <option value="USD">$ USD</option>
        <option value="EUR">€ EUR</option>
        <option value="GBP">£ GBP</option>
        <option value="TRY">₺ TRY</option>
        <option value="JPY">¥ JPY</option>
    </select>
    <span>to</span>
    <select id="to-currency">
        <option value="USD">$ USD</option>
        <option value="EUR">€ EUR</option>
        <option value="GBP">£ GBP</option>
        <option value="TRY">₺ TRY</option>
        <option value="JPY">¥ JPY</option>
    </select>
    <button type="submit">Hesapla</button>
</form>
<p id="result"></p>
<h3>Döviz ve Kripto Para Grafik</h3>
<canvas id="currency-chart" width="700" height="250"></canvas>
    <table>
        <tr>
            <th>Para Birimi</th>
            <th>Değer</th>
        </tr>
        <?php foreach ($currencies as $currency): ?>
            <tr>
                <td><?php echo $currency; ?></td>
                <td><?php echo $currency == 'BTC' ? $btcPrice : (isset($data['conversion_rates'][$currency]) ? $data['conversion_rates'][$currency] : 'Veri Yok'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
        </div>
    <script>        
        document.getElementById("currency-converter").addEventListener("submit", function(event) {
        event.preventDefault();

        let amount = parseFloat(document.getElementById("amount").value);
        let fromCurrency = document.getElementById("from-currency").value;
        let toCurrency = document.getElementById("to-currency").value;

        const conversionRates = <?php echo json_encode($data['conversion_rates']); ?>;
        if (fromCurrency === toCurrency) {
            document.getElementById("result").textContent = "Aynı para birimi seçtiniz!";
            return;
        }

        let result = (amount * conversionRates[toCurrency]) / conversionRates[fromCurrency];
        document.getElementById("result").textContent = `${amount} ${fromCurrency} = ${result.toFixed(2)} ${toCurrency}`;
    });            
const selectedRates = <?php echo json_encode($selectedRates); ?>;
const labels = Object.keys(selectedRates);  
const values = Object.values(selectedRates);  

console.log('Veri Seti:', values);


const ctx = document.getElementById('currency-chart').getContext('2d');
const currencyChart = new Chart(ctx, {
    type: 'bar', 
    data: {
        labels: labels,  
        datasets: [{
            label: 'Döviz ve Kripto Para Kurları',
            data: values,  
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',  
                'rgba(54, 162, 235, 0.2)',  
                'rgba(255, 206, 86, 0.2)',  
                'rgba(75, 192, 192, 0.2)',  
                'rgba(153, 102, 255, 0.2)',  
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',  
                'rgba(54, 162, 235, 1)',  
                'rgba(255, 206, 86, 1)',  
                'rgba(75, 192, 192, 1)', 
                'rgba(153, 102, 255, 1)',  
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        },
        responsive: true,  
        plugins: {
            legend: {
                position: 'top', 
            },
            tooltip: {
                callbacks: {
                    label: function(tooltipItem) {
                        return tooltipItem.label + ': ' + tooltipItem.raw.toFixed(2); 
                    }
                }
            }
        }
    }
});
        
setInterval(() => {
    fetch('index.php')
        .then(response => response.text())
        .then(data => {            
            document.querySelector('table').innerHTML = data.split('<table')[1].split('</table>')[0];
        })
        .catch(error => console.error('Hata:', error));
}, 30000); 
    </script>
</body>
</html>