<?php
// Bu dosya, admin_login.php'den başarılı yönlendirme yapıldığında açılır.

// Basit Güvenlik Kontrolü: URL parametresine göre yetki kontrolü.
if (($_GET['auth'] ?? '') !== 'ok') {
    // Erişim izni yoksa, login sayfasına (kayit.html) geri yönlendir.
    header("Location: kayit.html");
    exit();
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Yönetimi | Kütüphane</title>
    
    <style>
        /* YÖNETİCİ PANELİ STİLLERİ */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .header-container {
            text-align: center;
            margin-bottom: 30px;
            padding: 15px;
            background-color: #1a237e;
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .header-container h1 {
            margin: 0;
            font-size: 28px;
        }

        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .reservation-table {
            width: 100%;
            border-collapse: collapse;
        }

        .reservation-table th, 
        .reservation-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        .reservation-table th {
            background-color: #e8eaf6;
            color: #1a237e;
            text-transform: uppercase;
            font-weight: bold;
        }

        .reservation-table tbody tr:hover {
            background-color: #f9f9f9;
        }

        /* Durum Butonları */
        .status-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.2s;
            width: 90px;
            margin-bottom: 5px;
            display: block; 
        }
        .status-btn.geldi {
            background-color: #4CAF50; 
            color: white;
        }
        .status-btn.gelmedi {
            background-color: #f44336; 
            color: white;
        }
        /* YENİ EKLENEN SİLME BUTONU STİLİ */
        .status-btn.delete {
            background-color: #95a5a6; /* Gri tonu */
            color: white;
            margin-top: 5px; 
        }

        .status-btn:hover {
            opacity: 0.8;
        }
        .status-btn.delete:hover {
            background-color: #e74c3c; /* Üzerine gelince kırmızı */
            opacity: 1;
        }
        
        /* Satır Renklendirmesi */
        .table-row.geldi-bg {
            background-color: #e8f5e9;
        }
        .table-row.gelmedi-bg {
            background-color: #ffebee;
        }
        
        /* --- FİLTRELEME VE ARAMA STİLLERİ (Metinle Uyumlu) --- */
        
        /* Ana Kapsayıcı */
        #management-tools {
            text-align: center;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        /* Arama Kutusu Kapsayıcısı */
        .search-container {
            display: inline-block;
            margin-right: 15px;
        }

        /* Arama Input Alanı (search-input) */
        .search-input {
            padding: 10px 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
            width: 250px;
            transition: border-color 0.3s;
        }
        
        /* Input:focus Stili */
        .search-input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        /* Filtre Butonu Stili (filter-btn) */
        .filter-btn {
            padding: 10px 15px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .filter-btn:hover {
            background-color: #2980b9;
        }
        
        /* Filtre Seçenekleri Paneli */
        .filter-options select {
             padding: 10px 12px;
             border-radius: 4px;
             border: 1px solid #ccc;
             margin-right: 10px;
        }
        
        /* highlight Sınıfı (ARAMA VURGULAMASI İÇİN KULLANILACAK) */
        .highlight {
            background-color: #ffcc00; /* Sarı vurgu rengi */
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header-container" id="admin-header">
    <h1>Kütüphane Rezervasyon Yönetimi (YÖNETİCİ PANELİ)</h1>
</div>

<div id="management-tools" class="filter-btn-container">
    
    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Randevu Ara..." class="search-input" onkeyup="applyFilterAndSearch()">
    </div>
    
    <button onclick="toggleFilterOptions('filterOptionsContainer')" class="filter-btn" style="margin-right: 15px;">Filtre Seçenekleri</button>
    
    <button onclick="applyFilterAndSearch()" class="filter-btn">Uygula</button>

    <div class="filter-options" id="filterOptionsContainer" style="display: none; margin-top: 10px; align-items: center;">
        <select id="filterSelect">
            <option value="all">Tüm Randevular</option>
            <option value="date">Tarihe Göre Sıralama (Yeni)</option>
            <option value="duration">Süreye Göre Sıralama (Kısa)</option>
        </select>
    </div>
</div>

<div class="table-container" id="main-content">
    <table id="reservationTable" class="reservation-table">
        <thead>
            <tr>
                <th>Ad Soyad</th>
                <th>Masa No</th>
                <th>Başlangıç</th>
                <th>Bitiş</th>
                <th>Süre (dk)</th>
                <th>Giriş Kodu</th>
                <th>Durum</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody id="tableBody">
        </tbody>
    </table>
</div>

<script>
// --- YENİ EKLENEN FONKSİYON: Filtre Panelini Açma/Kapama ---
function toggleFilterOptions(elementId) {
    const element = document.getElementById(elementId);
    if (element.style.display === 'none' || element.style.display === '') {
        element.style.display = 'flex'; // Metinde istenen değer
    } else {
        element.style.display = 'none';
    }
}
// -----------------------------------------------------------

function getReservedDesks() {
    const reservedData = localStorage.getItem('reserved_desks');
    try {
        return reservedData ? JSON.parse(reservedData) : [];
    } catch (e) {
        return [];
    }
}

function updateStatus(index, newStatus) {
    let reservedDesks = getReservedDesks(); 
    
    if (index >= 0 && index < reservedDesks.length) {
        reservedDesks[index].status = newStatus;
        localStorage.setItem('reserved_desks', JSON.stringify(reservedDesks));
        applyFilterAndSearch(); // Durum güncellenince tabloyu yeniden çiz
    }
}

// YENİ EKLENEN: Randevuyu Local Storage'dan silme fonksiyonu
function deleteReservation(entryCode) {
    let reservedDesks = getReservedDesks();
    
    // Girilen giriş koduna sahip olmayanları filtreleyerek yeni listeyi oluştur
    const updatedList = reservedDesks.filter(reservation => 
        reservation.entry_code !== entryCode
    );

    if (updatedList.length < reservedDesks.length) {
        localStorage.setItem('reserved_desks', JSON.stringify(updatedList));
        // Silme sonrası tabloyu yeniden çiz
        applyFilterAndSearch(); 
        alert(`Giriş Kodu ${entryCode} olan randevu başarıyla silindi.`);
    } else {
        alert("Silinecek randevu bulunamadı.");
    }
}


// Yeni: Hücre İçeriğini Vurgulama Fonksiyonu
function highlightText(text, keyword) {
    if (!keyword) return text;

    const lowerText = text.toLowerCase();
    const lowerKeyword = keyword.toLowerCase();
    
    const parts = [];
    let lastIndex = 0;
    let matchIndex;

    // Metin içinde aranan kelimeyi bul ve parçalara ayır
    while ((matchIndex = lowerText.indexOf(lowerKeyword, lastIndex)) !== -1) {
        // Eşleşmeden önceki kısım
        parts.push(text.substring(lastIndex, matchIndex));
        // Eşleşen kısım (highlight sınıfı ile)
        parts.push(`<span class="highlight">${text.substring(matchIndex, matchIndex + lowerKeyword.length)}</span>`);
        lastIndex = matchIndex + lowerKeyword.length;
    }
    // Eşleşmeden sonraki kalan kısım
    parts.push(text.substring(lastIndex));
    
    return parts.join('');
}


// Metinde bahsedilen "Sort" ve Arama işlevi artık bu fonksiyonda
function applyFilterAndSearch() {
    const filterType = document.getElementById('filterSelect').value;
    const searchKeyword = document.getElementById('searchBox').value.toLowerCase();
    
    let reservedDesks = getReservedDesks();
    
    // 1. Arama İşlemi (Vurgulama için tüm randevuları tutuyoruz, sadece görünenleri filtreliyoruz)
    if (searchKeyword) {
        reservedDesks = reservedDesks.filter(reservation => {
            const fullName = (reservation.name + ' ' + reservation.surname).toLowerCase();
            const table = reservation.table.toLowerCase();
            const entryCode = reservation.entry_code.toLowerCase();
            
            // Ad Soyad, Masa No veya Giriş Kodu içinde arama
            return fullName.includes(searchKeyword) || 
                   table.includes(searchKeyword) || 
                   entryCode.includes(searchKeyword);
        });
    }

    // 2. Sıralama (Sort) İşlemi
    if (filterType === 'date') {
        // Tarihe göre sıralama (En yeniden en eskiye)
        reservedDesks.sort((a, b) => new Date(b.start_time) - new Date(a.start_time));
    } else if (filterType === 'duration') {
        // Süreye göre sıralama (En kısadan en uzuna)
        reservedDesks.sort((a, b) => a.duration - b.duration);
        
        // Sıralama yapıldıktan sonra Local Storage'a kaydetme (opsiyonel)
        // localStorage.setItem('reserved_desks', JSON.stringify(reservedDesks));
    }
    
    // Sıralanmış ve filtrelenmiş veriyi tabloya gönder
    displayReservations(reservedDesks, searchKeyword); 
}


function displayReservations(dataToShow, searchKeyword = '') {
    const tableBody = document.getElementById('tableBody');
    const reservedDesks = dataToShow || getReservedDesks(); 

    tableBody.innerHTML = ''; 

    reservedDesks.forEach((reservation, index) => {
        const row = tableBody.insertRow();
        const status = reservation.status || 'Bekliyor';
        row.className = `table-row ${status === 'Geldi' ? 'geldi-bg' : status === 'Gelmedi' ? 'gelmedi-bg' : ''}`;

        const startDate = new Date(reservation.start_time);
        
        if (isNaN(startDate.getTime())) {
            console.error("Geçersiz tarih formatı bulundu:", reservation.start_time);
            return; 
        }
        
        const endDate = new Date(startDate.getTime() + reservation.duration * 60000);
        
        const startDisplay = startDate.toLocaleString('tr-TR', { dateStyle: 'short', timeStyle: 'short' });
        const endDisplay = endDate.toLocaleString('tr-TR', { dateStyle: 'short', timeStyle: 'short' });
        
        const fullName = reservation.name + ' ' + reservation.surname;

        // Hücre içeriklerini vurgulayarak ekleme
        
        // 1. Ad Soyad
        row.insertCell().innerHTML = highlightText(fullName, searchKeyword);
        // 2. Masa No
        row.insertCell().innerHTML = highlightText(reservation.table, searchKeyword);
        // 3. Başlangıç
        row.insertCell().innerHTML = highlightText(startDisplay, searchKeyword);
        // 4. Bitiş
        row.insertCell().innerHTML = highlightText(endDisplay, searchKeyword);
        // 5. Süre
        row.insertCell().textContent = reservation.duration;
        // 6. Giriş Kodu
        row.insertCell().innerHTML = highlightText(reservation.entry_code, searchKeyword);
        // 7. Durum
        row.insertCell().textContent = status;

        // İşlemler (Durum Butonları) hücresi
        const actionCell = row.insertCell();
        
        // ÖNEMLİ: updateStatus'un Local Storage'daki orijinal veriyi bulabilmesi için, 
        // filtrelenmiş/sıralanmış listeden değil, entry_code üzerinden orijinal index'i bulmalıyız.
        const originalIndex = getReservedDesks().findIndex(r => r.entry_code === reservation.entry_code);

        // Geldi butonu 
        const geldiBtn = document.createElement('button');
        geldiBtn.textContent = 'Geldi';
        geldiBtn.className = 'status-btn geldi';
        geldiBtn.onclick = () => updateStatus(originalIndex, 'Geldi');
        actionCell.appendChild(geldiBtn);

        // Gelmedi butonu 
        const gelmediBtn = document.createElement('button');
        gelmediBtn.textContent = 'Gelmedi';
        gelmediBtn.className = 'status-btn gelmedi';
        gelmediBtn.onclick = () => updateStatus(originalIndex, 'Gelmedi');
        actionCell.appendChild(gelmediBtn);
        
        // YENİ EKLENEN: Silme butonu
        const deleteBtn = document.createElement('button');
        deleteBtn.textContent = 'Sil';
        deleteBtn.className = 'status-btn delete';
        deleteBtn.onclick = () => {
            const confirmDelete = confirm(`${fullName} kişisinin ${reservation.table} randevusunu kalıcı olarak silmek istediğinizden emin misiniz?`);
            if (confirmDelete) {
                 deleteReservation(reservation.entry_code);
            }
        };
        actionCell.appendChild(deleteBtn);
    });
}

// Sayfa yüklendiğinde randevuları yükle
document.addEventListener('DOMContentLoaded', () => {
    applyFilterAndSearch(); 
});
</script>

</body>
</html>