<?php

$servername = "localhost";
$username = "root";       
$password = "";           
$dbname = "library_db";   
$port = 3306;             

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $conn->connect_error);
}

$user_name = $_POST['user_name'];
$user_surname = $_POST['user_surname'];
$table_number = $_POST['table_number'];
$start_date = $_POST['reservation_date'];
$start_time_only = $_POST['reservation_time'];
$duration = (int)$_POST['duration_minutes'];
$giris_kodu = $_POST['entry_code'];

// Başlangıç ve bitiş zaman damgalarını hesapla
$start_datetime = $start_date . ' ' . $start_time_only . ':00';
$start_timestamp = strtotime($start_datetime);
$end_datetime = date('Y-m-d H:i:s', strtotime("+$duration minutes", $start_timestamp));

// Fonksiyon: Randevu çakışması kontrolü
function check_collision($conn, $table_number, $start_time, $end_time) {
    // Randevu çakışması, iki zaman aralığının birbirini kesip kesmediğini kontrol eder.
    $sql = "
        SELECT id FROM reservations 
        WHERE table_number = ? 
        AND (
            DATE_ADD(start_time, INTERVAL duration_minutes MINUTE) > ? 
            AND start_time < ?
        )
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", 
        $table_number, 
        $start_time, 
        $end_time
    );

    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0; // Çakışma varsa true döndür
}

// Öncelikle kendi PHP çakışma kontrolümüzü yapalım
if (check_collision($conn, $table_number, $start_datetime, $end_datetime)) {
    // Çakışma varsa, kullanıcıyı düzgün hata mesajı ile index.html'e yönlendir.
    header("Location: index.html?error=collision&table=" . urlencode($table_number));
    exit();
    
} else {
    // Çakışma yoksa, veritabanına kaydetmeyi dene
    $stmt = $conn->prepare("INSERT INTO reservations 
        (user_name, user_surname, start_time, duration_minutes, table_number, entry_code) 
        VALUES (?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssiss", 
        $user_name, 
        $user_surname, 
        $start_datetime, 
        $duration, 
        $table_number,
        $giris_kodu
    );

    if ($stmt->execute()) {
        
        // Başarılı kayıttan sonra onay mesajı için Local Storage'a verileri kaydet
        $confirm_name = $user_name . ' ' . $user_surname;
        $start_display = date('H:i', $start_timestamp);
        $end_display = date('H:i', strtotime($end_datetime));

        echo "<script>";
        echo "localStorage.setItem('reservation_status', 'success');";
        echo "localStorage.setItem('confirm_name', '" . addslashes($confirm_name) . "');";
        echo "localStorage.setItem('confirm_table', '" . addslashes($table_number) . "');";
        echo "localStorage.setItem('confirm_start', '" . $start_display . "');";
        echo "localStorage.setItem('confirm_end', '" . $end_display . "');";
        echo "localStorage.setItem('confirm_code', '" . $giris_kodu . "');";
        
        // Geçmiş randevular ve JS tarafında güncel doluluk kontrolü için ham verileri de kaydet
        echo "localStorage.setItem('raw_start_time', '" . addslashes($start_datetime) . "');";
        echo "localStorage.setItem('raw_duration_minutes', '" . $duration . "');";
        echo "localStorage.setItem('raw_reservation_date', '" . $start_date . "');";
        
        echo "window.location.href = 'index.html';";
        echo "</script>";
        exit(); 
        
    } else {
        // Veritabanı Duplicate Key hatası oluşursa (genellikle çakışma kontrolü kaçırıldığında),
        // yine de kullanıcıyı düzgün çakışma hata mesajına yönlendir.
        if (strpos($stmt->error, 'Duplicate') !== false) {
             header("Location: index.html?error=collision&table=" . urlencode($table_number));
             exit();
        }
        
        // Diğer veritabanı hatalarını göster (geliştirme amaçlı)
        echo "Hata: Kayıt Başarısız. " . $stmt->error;
        exit();
    }
}

$conn->close();
?>
