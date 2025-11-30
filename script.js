// // Data jurusan dan kelas SMKP AERO DIRGANTARA - 3 kelas untuk setiap tingkat (X, XI, XII)
// const jurusanData = {
//     "Airframe Powerplant": [
//         "X AP 1", "XI AP 1", "XII AP 1",
//         "X AP 2", "XI AP 2", "XII AP 2",
//         "X AP 3", "XI AP 3", "XII AP 3"
//     ],
//     "Electrical Avionics": [
//         "X EA 1", "XI EA 1", "XII EA 1",
//         "X EA 2", "XI EA 2", "XII EA 2",
//         "X EA 3", "XI EA 3", "XII EA 3"
//     ]
// };

// // Data siswa yang lengkap untuk setiap kelas
// const siswaData = [
//     // Airframe Powerplant - X AP 1 (12 siswa)
//     { id: 1, nama: "Ahmad Budi Santoso", kelas: "X AP 1", waktuAbsen: "07:05 WIB", status: "Hadir" },
//     { id: 2, nama: "Citra Lestari", kelas: "X AP 1", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 3, nama: "Doni Firmansyah", kelas: "X AP 1", waktuAbsen: "-", status: "Absen" },
//     { id: 4, nama: "Eka Putri Wulandari", kelas: "X AP 1", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 5, nama: "Fajar Setiawan", kelas: "X AP 1", waktuAbsen: "07:15 WIB", status: "Telat" },
//     { id: 6, nama: "Gita Ayu Lestari", kelas: "X AP 1", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 7, nama: "Hendra Pratama", kelas: "X AP 1", waktuAbsen: "-", status: "Sakit" },
//     { id: 8, nama: "Indah Permata Sari", kelas: "X AP 1", waktuAbsen: "06:55 WIB", status: "Hadir" },
//     { id: 9, nama: "Joko Susilo", kelas: "X AP 1", waktuAbsen: "07:10 WIB", status: "Telat" },
//     { id: 10, nama: "Kartika Sari", kelas: "X AP 1", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 11, nama: "Lukman Hakim", kelas: "X AP 1", waktuAbsen: "06:59 WIB", status: "Hadir" },
//     { id: 12, nama: "Maya Sari", kelas: "X AP 1", waktuAbsen: "-", status: "Izin" },
    
//     // Airframe Powerplant - X AP 2 (12 siswa)
//     { id: 13, nama: "Nina Wulandari", kelas: "X AP 2", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 14, nama: "Oki Pratama", kelas: "X AP 2", waktuAbsen: "07:08 WIB", status: "Hadir" },
//     { id: 15, nama: "Putri Anggraini", kelas: "X AP 2", waktuAbsen: "-", status: "Absen" },
//     { id: 16, nama: "Rizki Ramadhan", kelas: "X AP 2", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 17, nama: "Sari Dewi", kelas: "X AP 2", waktuAbsen: "07:12 WIB", status: "Telat" },
//     { id: 18, nama: "Tono Wijaya", kelas: "X AP 2", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 19, nama: "Umi Kulsum", kelas: "X AP 2", waktuAbsen: "-", status: "Sakit" },
//     { id: 20, nama: "Vina Melati", kelas: "X AP 2", waktuAbsen: "06:54 WIB", status: "Hadir" },
//     { id: 21, nama: "Wahyu Adi", kelas: "X AP 2", waktuAbsen: "07:09 WIB", status: "Telat" },
//     { id: 22, nama: "Yuni Astuti", kelas: "X AP 2", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 23, nama: "Zaki Firmansyah", kelas: "X AP 2", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 24, nama: "Ana Rosiana", kelas: "X AP 2", waktuAbsen: "-", status: "Izin" },
    
//     // Airframe Powerplant - X AP 3 (12 siswa)
//     { id: 25, nama: "Bambang Sutrisno", kelas: "X AP 3", waktuAbsen: "07:04 WIB", status: "Hadir" },
//     { id: 26, nama: "Cindy Permata", kelas: "X AP 3", waktuAbsen: "07:06 WIB", status: "Hadir" },
//     { id: 27, nama: "Dedi Kurniawan", kelas: "X AP 3", waktuAbsen: "-", status: "Absen" },
//     { id: 28, nama: "Elsa Fitriani", kelas: "X AP 3", waktuAbsen: "06:56 WIB", status: "Hadir" },
//     { id: 29, nama: "Farhan Maulana", kelas: "X AP 3", waktuAbsen: "07:14 WIB", status: "Telat" },
//     { id: 30, nama: "Gina Marlina", kelas: "X AP 3", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 31, nama: "Hadi Pranoto", kelas: "X AP 3", waktuAbsen: "-", status: "Sakit" },
//     { id: 32, nama: "Ira Wati", kelas: "X AP 3", waktuAbsen: "06:53 WIB", status: "Hadir" },
//     { id: 33, nama: "Jefri Andika", kelas: "X AP 3", waktuAbsen: "07:11 WIB", status: "Telat" },
//     { id: 34, nama: "Kiki Amalia", kelas: "X AP 3", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 35, nama: "Lia Safitri", kelas: "X AP 3", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 36, nama: "Maman Suherman", kelas: "X AP 3", waktuAbsen: "-", status: "Izin" },
    
//     // XI AP 1 (12 siswa)
//     { id: 37, nama: "Nando Pratista", kelas: "XI AP 1", waktuAbsen: "07:05 WIB", status: "Hadir" },
//     { id: 38, nama: "Olivia Sanjaya", kelas: "XI AP 1", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 39, nama: "Pandu Winata", kelas: "XI AP 1", waktuAbsen: "-", status: "Absen" },
//     { id: 40, nama: "Queen Astrid", kelas: "XI AP 1", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 41, nama: "Rendi Saputra", kelas: "XI AP 1", waktuAbsen: "07:15 WIB", status: "Telat" },
//     { id: 42, nama: "Siska Andini", kelas: "XI AP 1", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 43, nama: "Teguh Santoso", kelas: "XI AP 1", waktuAbsen: "-", status: "Sakit" },
//     { id: 44, nama: "Uci Lestari", kelas: "XI AP 1", waktuAbsen: "06:55 WIB", status: "Hadir" },
//     { id: 45, nama: "Vito Pratama", kelas: "XI AP 1", waktuAbsen: "07:10 WIB", status: "Telat" },
//     { id: 46, nama: "Winda Sari", kelas: "XI AP 1", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 47, nama: "Yoga Maulana", kelas: "XI AP 1", waktuAbsen: "06:59 WIB", status: "Hadir" },
//     { id: 48, nama: "Zahra Fitri", kelas: "XI AP 1", waktuAbsen: "-", status: "Izin" },
    
//     // XI AP 2 (12 siswa)
//     { id: 49, nama: "Ade Supriyadi", kelas: "XI AP 2", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 50, nama: "Bella Cantika", kelas: "XI AP 2", waktuAbsen: "07:08 WIB", status: "Hadir" },
//     { id: 51, nama: "Candra Wijaya", kelas: "XI AP 2", waktuAbsen: "-", status: "Absen" },
//     { id: 52, nama: "Dina Marlina", kelas: "XI AP 2", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 53, nama: "Eko Purnomo", kelas: "XI AP 2", waktuAbsen: "07:12 WIB", status: "Telat" },
//     { id: 54, nama: "Fanny Anggraeni", kelas: "XI AP 2", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 55, nama: "Gilang Ramadhan", kelas: "XI AP 2", waktuAbsen: "-", status: "Sakit" },
//     { id: 56, nama: "Hesti Wulandari", kelas: "XI AP 2", waktuAbsen: "06:54 WIB", status: "Hadir" },
//     { id: 57, nama: "Irfan Maulana", kelas: "XI AP 2", waktuAbsen: "07:09 WIB", status: "Telat" },
//     { id: 58, nama: "Juli Astuti", kelas: "XI AP 2", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 59, nama: "Koko Santoso", kelas: "XI AP 2", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 60, nama: "Lala Rosiana", kelas: "XI AP 2", waktuAbsen: "-", status: "Izin" },
    
//     // XI AP 3 (12 siswa)
//     { id: 61, nama: "Mario Kurniawan", kelas: "XI AP 3", waktuAbsen: "07:04 WIB", status: "Hadir" },
//     { id: 62, nama: "Nia Permata", kelas: "XI AP 3", waktuAbsen: "07:06 WIB", status: "Hadir" },
//     { id: 63, nama: "Omar Kurniawan", kelas: "XI AP 3", waktuAbsen: "-", status: "Absen" },
//     { id: 64, nama: "Putra Fitriani", kelas: "XI AP 3", waktuAbsen: "06:56 WIB", status: "Hadir" },
//     { id: 65, nama: "Rina Maulana", kelas: "XI AP 3", waktuAbsen: "07:14 WIB", status: "Telat" },
//     { id: 66, nama: "Santo Marlina", kelas: "XI AP 3", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 67, nama: "Tari Wati", kelas: "XI AP 3", waktuAbsen: "-", status: "Sakit" },
//     { id: 68, nama: "Ujang Pranoto", kelas: "XI AP 3", waktuAbsen: "06:53 WIB", status: "Hadir" },
//     { id: 69, nama: "Vina Andika", kelas: "XI AP 3", waktuAbsen: "07:11 WIB", status: "Telat" },
//     { id: 70, nama: "Wawan Amalia", kelas: "XI AP 3", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 71, nama: "Xavier Safitri", kelas: "XI AP 3", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 72, nama: "Yuni Suherman", kelas: "XI AP 3", waktuAbsen: "-", status: "Izin" },
    
//     // XII AP 1 (12 siswa)
//     { id: 73, nama: "Zaki Pratista", kelas: "XII AP 1", waktuAbsen: "07:05 WIB", status: "Hadir" },
//     { id: 74, nama: "Ari Sanjaya", kelas: "XII AP 1", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 75, nama: "Budi Winata", kelas: "XII AP 1", waktuAbsen: "-", status: "Absen" },
//     { id: 76, nama: "Cici Astrid", kelas: "XII AP 1", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 77, nama: "Dodi Saputra", kelas: "XII AP 1", waktuAbsen: "07:15 WIB", status: "Telat" },
//     { id: 78, nama: "Eva Andini", kelas: "XII AP 1", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 79, nama: "Feri Santoso", kelas: "XII AP 1", waktuAbsen: "-", status: "Sakit" },
//     { id: 80, nama: "Gita Lestari", kelas: "XII AP 1", waktuAbsen: "06:55 WIB", status: "Hadir" },
//     { id: 81, nama: "Hadi Pratama", kelas: "XII AP 1", waktuAbsen: "07:10 WIB", status: "Telat" },
//     { id: 82, nama: "Intan Sari", kelas: "XII AP 1", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 83, nama: "Joni Maulana", kelas: "XII AP 1", waktuAbsen: "06:59 WIB", status: "Hadir" },
//     { id: 84, nama: "Karin Fitri", kelas: "XII AP 1", waktuAbsen: "-", status: "Izin" },
    
//     // XII AP 2 (12 siswa)
//     { id: 85, nama: "Luki Supriyadi", kelas: "XII AP 2", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 86, nama: "Mira Cantika", kelas: "XII AP 2", waktuAbsen: "07:08 WIB", status: "Hadir" },
//     { id: 87, nama: "Nando Wijaya", kelas: "XII AP 2", waktuAbsen: "-", status: "Absen" },
//     { id: 88, nama: "Opik Marlina", kelas: "XII AP 2", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 89, nama: "Putri Purnomo", kelas: "XII AP 2", waktuAbsen: "07:12 WIB", status: "Telat" },
//     { id: 90, nama: "Rizky Anggraeni", kelas: "XII AP 2", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 91, nama: "Sari Ramadhan", kelas: "XII AP 2", waktuAbsen: "-", status: "Sakit" },
//     { id: 92, nama: "Toni Wulandari", kelas: "XII AP 2", waktuAbsen: "06:54 WIB", status: "Hadir" },
//     { id: 93, nama: "Umi Maulana", kelas: "XII AP 2", waktuAbsen: "07:09 WIB", status: "Telat" },
//     { id: 94, nama: "Vino Astuti", kelas: "XII AP 2", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 95, nama: "Windi Santoso", kelas: "XII AP 2", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 96, nama: "Yuda Rosiana", kelas: "XII AP 2", waktuAbsen: "-", status: "Izin" },
    
//     // XII AP 3 (12 siswa)
//     { id: 97, nama: "Zara Kurniawan", kelas: "XII AP 3", waktuAbsen: "07:04 WIB", status: "Hadir" },
//     { id: 98, nama: "Ahmad Permata", kelas: "XII AP 3", waktuAbsen: "07:06 WIB", status: "Hadir" },
//     { id: 99, nama: "Bambang Kurniawan", kelas: "XII AP 3", waktuAbsen: "-", status: "Absen" },
//     { id: 100, nama: "Cindy Fitriani", kelas: "XII AP 3", waktuAbsen: "06:56 WIB", status: "Hadir" },
//     { id: 101, nama: "Dedi Maulana", kelas: "XII AP 3", waktuAbsen: "07:14 WIB", status: "Telat" },
//     { id: 102, nama: "Elsa Marlina", kelas: "XII AP 3", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 103, nama: "Farhan Wati", kelas: "XII AP 3", waktuAbsen: "-", status: "Sakit" },
//     { id: 104, nama: "Gina Pranoto", kelas: "XII AP 3", waktuAbsen: "06:53 WIB", status: "Hadir" },
//     { id: 105, nama: "Hadi Andika", kelas: "XII AP 3", waktuAbsen: "07:11 WIB", status: "Telat" },
//     { id: 106, nama: "Ira Amalia", kelas: "XII AP 3", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 107, nama: "Jefri Safitri", kelas: "XII AP 3", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 108, nama: "Kiki Suherman", kelas: "XII AP 3", waktuAbsen: "-", status: "Izin" },
    
//     // Electrical Avionics - X EA 1 (12 siswa)
//     { id: 109, nama: "Lia Pratista", kelas: "X EA 1", waktuAbsen: "07:05 WIB", status: "Hadir" },
//     { id: 110, nama: "Maman Sanjaya", kelas: "X EA 1", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 111, nama: "Nando Winata", kelas: "X EA 1", waktuAbsen: "-", status: "Absen" },
//     { id: 112, nama: "Olivia Astrid", kelas: "X EA 1", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 113, nama: "Pandu Saputra", kelas: "X EA 1", waktuAbsen: "07:15 WIB", status: "Telat" },
//     { id: 114, nama: "Queen Andini", kelas: "X EA 1", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 115, nama: "Rendi Santoso", kelas: "X EA 1", waktuAbsen: "-", status: "Sakit" },
//     { id: 116, nama: "Siska Lestari", kelas: "X EA 1", waktuAbsen: "06:55 WIB", status: "Hadir" },
//     { id: 117, nama: "Teguh Pratama", kelas: "X EA 1", waktuAbsen: "07:10 WIB", status: "Telat" },
//     { id: 118, nama: "Uci Sari", kelas: "X EA 1", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 119, nama: "Vito Maulana", kelas: "X EA 1", waktuAbsen: "06:59 WIB", status: "Hadir" },
//     { id: 120, nama: "Winda Fitri", kelas: "X EA 1", waktuAbsen: "-", status: "Izin" },
    
//     // X EA 2 (12 siswa)
//     { id: 121, nama: "Yoga Supriyadi", kelas: "X EA 2", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 122, nama: "Zahra Cantika", kelas: "X EA 2", waktuAbsen: "07:08 WIB", status: "Hadir" },
//     { id: 123, nama: "Ade Wijaya", kelas: "X EA 2", waktuAbsen: "-", status: "Absen" },
//     { id: 124, nama: "Bella Marlina", kelas: "X EA 2", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 125, nama: "Candra Purnomo", kelas: "X EA 2", waktuAbsen: "07:12 WIB", status: "Telat" },
//     { id: 126, nama: "Dina Anggraeni", kelas: "X EA 2", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 127, nama: "Eko Ramadhan", kelas: "X EA 2", waktuAbsen: "-", status: "Sakit" },
//     { id: 128, nama: "Fanny Wulandari", kelas: "X EA 2", waktuAbsen: "06:54 WIB", status: "Hadir" },
//     { id: 129, nama: "Gilang Maulana", kelas: "X EA 2", waktuAbsen: "07:09 WIB", status: "Telat" },
//     { id: 130, nama: "Hesti Astuti", kelas: "X EA 2", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 131, nama: "Irfan Santoso", kelas: "X EA 2", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 132, nama: "Juli Rosiana", kelas: "X EA 2", waktuAbsen: "-", status: "Izin" },
    
//     // X EA 3 (12 siswa)
//     { id: 133, nama: "Koko Kurniawan", kelas: "X EA 3", waktuAbsen: "07:04 WIB", status: "Hadir" },
//     { id: 134, nama: "Lala Permata", kelas: "X EA 3", waktuAbsen: "07:06 WIB", status: "Hadir" },
//     { id: 135, nama: "Mario Kurniawan", kelas: "X EA 3", waktuAbsen: "-", status: "Absen" },
//     { id: 136, nama: "Nia Fitriani", kelas: "X EA 3", waktuAbsen: "06:56 WIB", status: "Hadir" },
//     { id: 137, nama: "Omar Maulana", kelas: "X EA 3", waktuAbsen: "07:14 WIB", status: "Telat" },
//     { id: 138, nama: "Putra Marlina", kelas: "X EA 3", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 139, nama: "Rina Wati", kelas: "X EA 3", waktuAbsen: "-", status: "Sakit" },
//     { id: 140, nama: "Santo Pranoto", kelas: "X EA 3", waktuAbsen: "06:53 WIB", status: "Hadir" },
//     { id: 141, nama: "Tari Andika", kelas: "X EA 3", waktuAbsen: "07:11 WIB", status: "Telat" },
//     { id: 142, nama: "Ujang Amalia", kelas: "X EA 3", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 143, nama: "Vina Safitri", kelas: "X EA 3", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 144, nama: "Wawan Suherman", kelas: "X EA 3", waktuAbsen: "-", status: "Izin" },
    
//     // XI EA 1 (12 siswa)
//     { id: 145, nama: "Xavier Pratista", kelas: "XI EA 1", waktuAbsen: "07:05 WIB", status: "Hadir" },
//     { id: 146, nama: "Yuni Sanjaya", kelas: "XI EA 1", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 147, nama: "Zaki Winata", kelas: "XI EA 1", waktuAbsen: "-", status: "Absen" },
//     { id: 148, nama: "Ari Astrid", kelas: "XI EA 1", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 149, nama: "Budi Saputra", kelas: "XI EA 1", waktuAbsen: "07:15 WIB", status: "Telat" },
//     { id: 150, nama: "Cici Andini", kelas: "XI EA 1", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 151, nama: "Dodi Santoso", kelas: "XI EA 1", waktuAbsen: "-", status: "Sakit" },
//     { id: 152, nama: "Eva Lestari", kelas: "XI EA 1", waktuAbsen: "06:55 WIB", status: "Hadir" },
//     { id: 153, nama: "Feri Pratama", kelas: "XI EA 1", waktuAbsen: "07:10 WIB", status: "Telat" },
//     { id: 154, nama: "Gita Sari", kelas: "XI EA 1", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 155, nama: "Hadi Maulana", kelas: "XI EA 1", waktuAbsen: "06:59 WIB", status: "Hadir" },
//     { id: 156, nama: "Intan Fitri", kelas: "XI EA 1", waktuAbsen: "-", status: "Izin" },
    
//     // XI EA 2 (12 siswa)
//     { id: 157, nama: "Joni Supriyadi", kelas: "XI EA 2", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 158, nama: "Karin Cantika", kelas: "XI EA 2", waktuAbsen: "07:08 WIB", status: "Hadir" },
//     { id: 159, nama: "Luki Wijaya", kelas: "XI EA 2", waktuAbsen: "-", status: "Absen" },
//     { id: 160, nama: "Mira Marlina", kelas: "XI EA 2", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 161, nama: "Nando Purnomo", kelas: "XI EA 2", waktuAbsen: "07:12 WIB", status: "Telat" },
//     { id: 162, nama: "Opik Anggraeni", kelas: "XI EA 2", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 163, nama: "Putri Ramadhan", kelas: "XI EA 2", waktuAbsen: "-", status: "Sakit" },
//     { id: 164, nama: "Rizky Wulandari", kelas: "XI EA 2", waktuAbsen: "06:54 WIB", status: "Hadir" },
//     { id: 165, nama: "Sari Maulana", kelas: "XI EA 2", waktuAbsen: "07:09 WIB", status: "Telat" },
//     { id: 166, nama: "Toni Astuti", kelas: "XI EA 2", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 167, nama: "Umi Santoso", kelas: "XI EA 2", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 168, nama: "Vino Rosiana", kelas: "XI EA 2", waktuAbsen: "-", status: "Izin" },
    
//     // XI EA 3 (12 siswa)
//     { id: 169, nama: "Windi Kurniawan", kelas: "XI EA 3", waktuAbsen: "07:04 WIB", status: "Hadir" },
//     { id: 170, nama: "Yuda Permata", kelas: "XI EA 3", waktuAbsen: "07:06 WIB", status: "Hadir" },
//     { id: 171, nama: "Zara Kurniawan", kelas: "XI EA 3", waktuAbsen: "-", status: "Absen" },
//     { id: 172, nama: "Ahmad Fitriani", kelas: "XI EA 3", waktuAbsen: "06:56 WIB", status: "Hadir" },
//     { id: 173, nama: "Bambang Maulana", kelas: "XI EA 3", waktuAbsen: "07:14 WIB", status: "Telat" },
//     { id: 174, nama: "Cindy Marlina", kelas: "XI EA 3", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 175, nama: "Dedi Wati", kelas: "XI EA 3", waktuAbsen: "-", status: "Sakit" },
//     { id: 176, nama: "Elsa Pranoto", kelas: "XI EA 3", waktuAbsen: "06:53 WIB", status: "Hadir" },
//     { id: 177, nama: "Farhan Andika", kelas: "XI EA 3", waktuAbsen: "07:11 WIB", status: "Telat" },
//     { id: 178, nama: "Gina Amalia", kelas: "XI EA 3", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 179, nama: "Hadi Safitri", kelas: "XI EA 3", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 180, nama: "Ira Suherman", kelas: "XI EA 3", waktuAbsen: "-", status: "Izin" },
    
//     // XII EA 1 (12 siswa)
//     { id: 181, nama: "Jefri Pratista", kelas: "XII EA 1", waktuAbsen: "07:05 WIB", status: "Hadir" },
//     { id: 182, nama: "Kiki Sanjaya", kelas: "XII EA 1", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 183, nama: "Lia Winata", kelas: "XII EA 1", waktuAbsen: "-", status: "Absen" },
//     { id: 184, nama: "Maman Astrid", kelas: "XII EA 1", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 185, nama: "Nando Saputra", kelas: "XII EA 1", waktuAbsen: "07:15 WIB", status: "Telat" },
//     { id: 186, nama: "Olivia Andini", kelas: "XII EA 1", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 187, nama: "Pandu Santoso", kelas: "XII EA 1", waktuAbsen: "-", status: "Sakit" },
//     { id: 188, nama: "Queen Lestari", kelas: "XII EA 1", waktuAbsen: "06:55 WIB", status: "Hadir" },
//     { id: 189, nama: "Rendi Pratama", kelas: "XII EA 1", waktuAbsen: "07:10 WIB", status: "Telat" },
//     { id: 190, nama: "Siska Sari", kelas: "XII EA 1", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 191, nama: "Teguh Maulana", kelas: "XII EA 1", waktuAbsen: "06:59 WIB", status: "Hadir" },
//     { id: 192, nama: "Uci Fitri", kelas: "XII EA 1", waktuAbsen: "-", status: "Izin" },
    
//     // XII EA 2 (12 siswa)
//     { id: 193, nama: "Vito Supriyadi", kelas: "XII EA 2", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 194, nama: "Winda Cantika", kelas: "XII EA 2", waktuAbsen: "07:08 WIB", status: "Hadir" },
//     { id: 195, nama: "Yoga Wijaya", kelas: "XII EA 2", waktuAbsen: "-", status: "Absen" },
//     { id: 196, nama: "Zahra Marlina", kelas: "XII EA 2", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 197, nama: "Ade Purnomo", kelas: "XII EA 2", waktuAbsen: "07:12 WIB", status: "Telat" },
//     { id: 198, nama: "Bella Anggraeni", kelas: "XII EA 2", waktuAbsen: "07:00 WIB", status: "Hadir" },
//     { id: 199, nama: "Candra Ramadhan", kelas: "XII EA 2", waktuAbsen: "-", status: "Sakit" },
//     { id: 200, nama: "Dina Wulandari", kelas: "XII EA 2", waktuAbsen: "06:54 WIB", status: "Hadir" },
//     { id: 201, nama: "Eko Maulana", kelas: "XII EA 2", waktuAbsen: "07:09 WIB", status: "Telat" },
//     { id: 202, nama: "Fanny Astuti", kelas: "XII EA 2", waktuAbsen: "07:02 WIB", status: "Hadir" },
//     { id: 203, nama: "Gilang Santoso", kelas: "XII EA 2", waktuAbsen: "06:58 WIB", status: "Hadir" },
//     { id: 204, nama: "Hesti Rosiana", kelas: "XII EA 2", waktuAbsen: "-", status: "Izin" },
    
//     // XII EA 3 (12 siswa)
//     { id: 205, nama: "Irfan Kurniawan", kelas: "XII EA 3", waktuAbsen: "07:04 WIB", status: "Hadir" },
//     { id: 206, nama: "Juli Permata", kelas: "XII EA 3", waktuAbsen: "07:06 WIB", status: "Hadir" },
//     { id: 207, nama: "Koko Kurniawan", kelas: "XII EA 3", waktuAbsen: "-", status: "Absen" },
//     { id: 208, nama: "Lala Fitriani", kelas: "XII EA 3", waktuAbsen: "06:56 WIB", status: "Hadir" },
//     { id: 209, nama: "Mario Maulana", kelas: "XII EA 3", waktuAbsen: "07:14 WIB", status: "Telat" },
//     { id: 210, nama: "Nia Marlina", kelas: "XII EA 3", waktuAbsen: "07:01 WIB", status: "Hadir" },
//     { id: 211, nama: "Omar Wati", kelas: "XII EA 3", waktuAbsen: "-", status: "Sakit" },
//     { id: 212, nama: "Putra Pranoto", kelas: "XII EA 3", waktuAbsen: "06:53 WIB", status: "Hadir" },
//     { id: 213, nama: "Rina Andika", kelas: "XII EA 3", waktuAbsen: "07:11 WIB", status: "Telat" },
//     { id: 214, nama: "Santo Amalia", kelas: "XII EA 3", waktuAbsen: "07:03 WIB", status: "Hadir" },
//     { id: 215, nama: "Tari Safitri", kelas: "XII EA 3", waktuAbsen: "06:57 WIB", status: "Hadir" },
//     { id: 216, nama: "Ujang Suherman", kelas: "XII EA 3", waktuAbsen: "-", status: "Izin" }
// ];

// // Data guru (dalam aplikasi nyata, data ini akan berasal dari database)
// const guruData = {
//     nama: "Guru Mata Pelajaran",
//     username: "guru",
//     password: "Guru123"
// };

// // Data absensi yang disimpan
// let absensiData = JSON.parse(localStorage.getItem('absensiData')) || [];

// // Variabel global untuk filter
// let currentJurusanFilter = "all";
// let currentKelasFilter = "all";
// let currentTanggalFilter = "";

// // Fungsi untuk mengisi dropdown jurusan
// function populateJurusanDropdown() {
//     const dropdown = document.getElementById('filter-jurusan');
//     const inputJurusan = document.getElementById('input-jurusan');
//     const laporanKelas = document.getElementById('laporan-kelas');
    
//     if (dropdown) {
//         dropdown.innerHTML = '<option value="all">Semua Jurusan</option>';
        
//         Object.keys(jurusanData).forEach(jurusan => {
//             const option = document.createElement('option');
//             option.value = jurusan;
//             option.textContent = jurusan;
//             dropdown.appendChild(option);
//         });
//     }
    
//     if (inputJurusan) {
//         inputJurusan.innerHTML = '<option value="">Pilih Jurusan</option>';
        
//         Object.keys(jurusanData).forEach(jurusan => {
//             const option = document.createElement('option');
//             option.value = jurusan;
//             option.textContent = jurusan;
//             inputJurusan.appendChild(option);
//         });
//     }

//     if (laporanKelas) {
//         laporanKelas.innerHTML = '<option value="all">Semua Kelas</option>';
        
//         Object.values(jurusanData).flat().forEach(kelas => {
//             const option = document.createElement('option');
//             option.value = kelas;
//             option.textContent = kelas;
//             laporanKelas.appendChild(option);
//         });
//     }
// }

// // Fungsi untuk mengisi dropdown kelas berdasarkan jurusan yang dipilih
// function populateKelasDropdown(jurusan) {
//     const dropdown = document.getElementById('filter-kelas');
//     const inputKelas = document.getElementById('input-kelas');
    
//     if (dropdown) {
//         dropdown.innerHTML = '<option value="all">Semua Kelas</option>';
        
//         if (jurusan && jurusan !== "all") {
//             jurusanData[jurusan].forEach(kelas => {
//                 const option = document.createElement('option');
//                 option.value = kelas;
//                 option.textContent = kelas;
//                 dropdown.appendChild(option);
//             });
//         }
//     }
    
//     if (inputKelas) {
//         inputKelas.innerHTML = '<option value="">Pilih Kelas</option>';
        
//         if (jurusan) {
//             jurusanData[jurusan].forEach(kelas => {
//                 const option = document.createElement('option');
//                 option.value = kelas;
//                 option.textContent = kelas;
//                 inputKelas.appendChild(option);
//             });
//         }
//     }
// }

// // Fungsi untuk mengisi dropdown kelas untuk semua jurusan
// function populateAllKelas() {
//     const dropdown = document.getElementById('filter-kelas');
//     if (dropdown) {
//         dropdown.innerHTML = '<option value="all">Semua Kelas</option>';
        
//         Object.values(jurusanData).flat().forEach(kelas => {
//             const option = document.createElement('option');
//             option.value = kelas;
//             option.textContent = kelas;
//             dropdown.appendChild(option);
//         });
//     }
// }

// // Fungsi untuk memfilter data absensi berdasarkan jurusan, kelas, dan tanggal
// function filterAbsensiData() {
//     let filteredData = absensiData;
    
//     if (currentJurusanFilter !== "all") {
//         filteredData = filteredData.filter(absensi => {
//             const jurusanAbsensi = Object.keys(jurusanData).find(jurusan => 
//                 jurusanData[jurusan].includes(absensi.kelas)
//             );
//             return jurusanAbsensi === currentJurusanFilter;
//         });
//     }
    
//     if (currentKelasFilter !== "all") {
//         filteredData = filteredData.filter(absensi => absensi.kelas === currentKelasFilter);
//     }
    
//     if (currentTanggalFilter) {
//         filteredData = filteredData.filter(absensi => absensi.tanggal === currentTanggalFilter);
//     }
    
//     return filteredData;
// }

// // Fungsi untuk menampilkan daftar absensi
// function renderDaftarAbsensi() {
//     const tbody = document.getElementById('daftar-absensi');
//     if (!tbody) return;
    
//     tbody.innerHTML = '';
    
//     const filteredData = filterAbsensiData();
    
//     if (filteredData.length === 0) {
//         const row = document.createElement('tr');
//         row.innerHTML = `
//             <td colspan="7" style="text-align: center; color: var(--gray);">
//                 Tidak ada data absensi untuk filter yang dipilih
//             </td>
//         `;
//         tbody.appendChild(row);
//         return;
//     }
    
//     filteredData.forEach(absensi => {
//         const row = document.createElement('tr');
        
//         let statusClass = '';
//         if (absensi.status === 'Hadir') statusClass = 'status-hadir';
//         else if (absensi.status === 'Absen') statusClass = 'status-absen';
//         else if (absensi.status === 'Izin') statusClass = 'status-telat';
//         else if (absensi.status === 'Sakit') statusClass = 'status-telat';
        
//         row.innerHTML = `
//             <td>${absensi.namaSiswa}</td>
//             <td>${absensi.kelas}</td>
//             <td>${formatTanggal(absensi.tanggal)}</td>
//             <td>${absensi.waktu || '-'}</td>
//             <td><span class="status ${statusClass}">${absensi.status}</span></td>
//             <td>${absensi.keterangan || '-'}</td>
//             <td>
//                 <button class="btn-small edit-btn" data-id="${absensi.id}">Edit</button>
//                 <button class="btn-small delete-btn" data-id="${absensi.id}">Hapus</button>
//             </td>
//         `;
        
//         tbody.appendChild(row);
//     });
    
//     // Tambahkan event listener untuk tombol edit dan hapus
//     document.querySelectorAll('.edit-btn').forEach(btn => {
//         btn.addEventListener('click', function() {
//             const id = this.getAttribute('data-id');
//             editAbsensi(id);
//         });
//     });
    
//     document.querySelectorAll('.delete-btn').forEach(btn => {
//         btn.addEventListener('click', function() {
//             const id = this.getAttribute('data-id');
//             hapusAbsensi(id);
//         });
//     });
// }

// // Fungsi untuk format tanggal
// function formatTanggal(tanggal) {
//     const options = { day: '2-digit', month: '2-digit', year: 'numeric' };
//     return new Date(tanggal).toLocaleDateString('id-ID', options);
// }

// // Fungsi untuk menampilkan tanggal saat ini
// function displayCurrentDate() {
//     const now = new Date();
//     const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
//     const formattedDate = now.toLocaleDateString('id-ID', options);
    
//     const dateElement = document.getElementById('current-date');
//     if (dateElement) {
//         dateElement.textContent = formattedDate;
//     }
// }

// // Fungsi untuk logout
// function handleLogout() {
//     // Hapus status login
//     localStorage.removeItem('isLoggedIn');
//     localStorage.removeItem('userName');
    
//     // Kembali ke halaman login
//     window.location.href = 'login.html';
// }

// // Fungsi untuk menyimpan absensi
// function handleAbsensiSubmit(event) {
//     event.preventDefault();
    
//     const namaSiswa = document.getElementById('input-siswa').value;
//     const kelas = document.getElementById('input-kelas').value;
//     const tanggal = document.getElementById('input-tanggal').value;
//     const status = document.getElementById('input-status').value;
//     const keterangan = document.getElementById('input-keterangan').value;
    
//     const newAbsensi = {
//         id: Date.now(),
//         namaSiswa,
//         kelas,
//         tanggal,
//         status,
//         keterangan,
//         waktu: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB'
//     };
    
//     absensiData.push(newAbsensi);
//     localStorage.setItem('absensiData', JSON.stringify(absensiData));
    
//     alert('Absensi berhasil disimpan!');
//     document.getElementById('absensi-form').reset();
//     document.getElementById('input-tanggal').valueAsDate = new Date();
    
//     renderDaftarAbsensi();
// }

// // Fungsi untuk edit absensi
// function editAbsensi(id) {
//     const absensi = absensiData.find(item => item.id == id);
//     if (!absensi) return;
    
//     // Isi form dengan data absensi yang akan diedit
//     document.getElementById('input-siswa').value = absensi.namaSiswa;
//     document.getElementById('input-kelas').value = absensi.kelas;
//     document.getElementById('input-tanggal').value = absensi.tanggal;
//     document.getElementById('input-status').value = absensi.status;
//     document.getElementById('input-keterangan').value = absensi.keterangan || '';
    
//     // Hapus absensi lama
//     hapusAbsensi(id, false);
    
//     // Scroll ke form input
//     document.getElementById('absensi-form').scrollIntoView({ behavior: 'smooth' });
// }

// // Fungsi untuk hapus absensi
// function hapusAbsensi(id, confirm = true) {
//     if (confirm && !window.confirm('Apakah Anda yakin ingin menghapus absensi ini?')) {
//         return;
//     }
    
//     absensiData = absensiData.filter(item => item.id != id);
//     localStorage.setItem('absensiData', JSON.stringify(absensiData));
    
//     if (confirm) {
//         alert('Absensi berhasil dihapus!');
//     }
    
//     renderDaftarAbsensi();
// }

// // Fungsi untuk reset filter
// function resetFilter() {
//     currentJurusanFilter = "all";
//     currentKelasFilter = "all";
//     currentTanggalFilter = "";
    
//     document.getElementById('filter-jurusan').value = "all";
//     document.getElementById('filter-kelas').value = "all";
//     document.getElementById('filter-tanggal').value = "";
    
//     renderDaftarAbsensi();
// }

// // Fungsi untuk menampilkan data di dashboard
// function renderDashboardData() {
//     // Update statistik
//     const totalSiswa = siswaData.length;
//     const hadirHariIni = siswaData.filter(siswa => siswa.status === 'Hadir').length;
//     const tidakHadir = siswaData.filter(siswa => siswa.status === 'Absen').length;
//     const tingkatKehadiran = ((hadirHariIni / totalSiswa) * 100).toFixed(1);
    
//     document.getElementById('total-siswa').textContent = totalSiswa;
//     document.getElementById('hadir-hari-ini').textContent = hadirHariIni;
//     document.getElementById('tidak-hadir').textContent = tidakHadir;
//     document.getElementById('tingkat-kehadiran').textContent = `${tingkatKehadiran}%`;
    
//     // Tampilkan aktivitas absensi terkini
//     const tbody = document.getElementById('absensi-tbody');
//     if (tbody) {
//         tbody.innerHTML = '';
        
//         // Ambil 10 data terbaru
//         const recentData = siswaData.slice(0, 10);
        
//         recentData.forEach(siswa => {
//             const row = document.createElement('tr');
            
//             let statusClass = '';
//             if (siswa.status === 'Hadir') statusClass = 'status-hadir';
//             else if (siswa.status === 'Absen') statusClass = 'status-absen';
//             else if (siswa.status === 'Telat') statusClass = 'status-telat';
//             else if (siswa.status === 'Izin') statusClass = 'status-telat';
//             else if (siswa.status === 'Sakit') statusClass = 'status-telat';
            
//             row.innerHTML = `
//                 <td>${siswa.nama}</td>
//                 <td>${siswa.kelas}</td>
//                 <td>${siswa.waktuAbsen}</td>
//                 <td><span class="status ${statusClass}">${siswa.status}</span></td>
//             `;
            
//             tbody.appendChild(row);
//         });
//     }
// }

// // Fungsi untuk menangani login
// function handleLogin(event) {
//     event.preventDefault();
    
//     const username = document.getElementById('username').value;
//     const password = document.getElementById('password').value;
    
//     // Periksa kredensial
//     if (username === guruData.username && password === guruData.password) {
//         // Login berhasil
//         localStorage.setItem('isLoggedIn', 'true');
//         localStorage.setItem('userName', guruData.nama);
//         window.location.href = 'dashboard.html';
//     } else {
//         alert('Username atau password salah! Silakan gunakan username: "guru" dan password: "Guru123"');
//     }
// }

// // Event Listeners
// document.addEventListener('DOMContentLoaded', function() {
//     // Cek status login
//     const isLoggedIn = localStorage.getItem('isLoggedIn');
//     const currentPage = window.location.pathname.split('/').pop();
    
//     // Jika belum login dan bukan di halaman login atau index, redirect ke login
//     if (isLoggedIn !== 'true' && currentPage !== 'login.html' && currentPage !== 'index.html') {
//         window.location.href = 'login.html';
//         return;
//     }
    
//     // Jika sudah login dan di halaman login, redirect ke dashboard
//     if (isLoggedIn === 'true' && currentPage === 'login.html') {
//         window.location.href = 'dashboard.html';
//         return;
//     }
    
//     // Setup halaman login
//     if (currentPage === 'login.html') {
//         const loginForm = document.getElementById('login-form');
//         if (loginForm) {
//             loginForm.addEventListener('submit', handleLogin);
//         }
        
//         // Tampilkan info login
//         const loginInfo = document.querySelector('.login-info p');
//         if (loginInfo) {
//             loginInfo.innerHTML = `Gunakan Username: <strong>${guruData.username}</strong> Password: <strong>${guruData.password}</strong>`;
//         }
//     }
    
//     // Setup halaman dashboard
//     if (currentPage === 'dashboard.html') {
//         // Tampilkan nama guru
//         const userName = localStorage.getItem('userName') || 'Guru';
//         document.getElementById('welcome-message').textContent = `Selamat Datang, ${userName}!`;
        
//         // Isi dropdown jurusan dan kelas
//         populateJurusanDropdown();
//         populateAllKelas();
        
//         // Tampilkan tanggal
//         displayCurrentDate();
        
//         // Tampilkan data dashboard
//         renderDashboardData();
//     }
    
//     // Setup halaman kelola absensi
//     if (currentPage === 'kelola-absensi.html') {
//         populateJurusanDropdown();
//         populateAllKelas();
//         renderDaftarAbsensi();
//         displayCurrentDate();
        
//         // Set tanggal hari ini sebagai default
//         document.getElementById('input-tanggal').valueAsDate = new Date();
//         document.getElementById('filter-tanggal').valueAsDate = new Date();
//         currentTanggalFilter = new Date().toISOString().split('T')[0];
        
//         // Event listener untuk form absensi
//         document.getElementById('absensi-form').addEventListener('submit', handleAbsensiSubmit);
        
//         // Event listener untuk filter jurusan
//         document.getElementById('filter-jurusan').addEventListener('change', function() {
//             currentJurusanFilter = this.value;
//             if (this.value === "all") {
//                 populateAllKelas();
//             } else {
//                 populateKelasDropdown(this.value);
//             }
//             currentKelasFilter = "all";
//             document.getElementById('filter-kelas').value = "all";
//             renderDaftarAbsensi();
//         });
        
//         // Event listener untuk filter kelas
//         document.getElementById('filter-kelas').addEventListener('change', function() {
//             currentKelasFilter = this.value;
//             renderDaftarAbsensi();
//         });
        
//         // Event listener untuk filter tanggal
//         document.getElementById('filter-tanggal').addEventListener('change', function() {
//             currentTanggalFilter = this.value;
//             renderDaftarAbsensi();
//         });
        
//         // Event listener untuk reset filter
//         document.getElementById('reset-filter').addEventListener('click', resetFilter);
        
//         // Event listener untuk export absensi
//         document.getElementById('export-absensi').addEventListener('click', function() {
//             alert('Fitur export data akan segera tersedia!');
//         });
        
//         // Event listener untuk tambah absensi
//         document.getElementById('tambah-absensi').addEventListener('click', function() {
//             document.getElementById('absensi-form').scrollIntoView({ behavior: 'smooth' });
//         });
        
//         // Event listener untuk input jurusan (mengisi kelas berdasarkan jurusan)
//         document.getElementById('input-jurusan').addEventListener('change', function() {
//             populateKelasDropdown(this.value);
//         });
//     }
    
//     // Setup halaman laporan siswa
//     if (currentPage === 'laporan-siswa.html') {
//         populateJurusanDropdown();
//         displayCurrentDate();
        
//         // Event listener untuk generate laporan
//         document.getElementById('generate-laporan').addEventListener('click', function() {
//             alert('Fitur generate laporan akan segera tersedia!');
//         });
        
//         // Event listener untuk export PDF
//         document.getElementById('export-pdf').addEventListener('click', function() {
//             alert('Fitur export PDF akan segera tersedia!');
//         });
//     }
    
//     // Setup halaman profil
//     if (currentPage === 'profil.html') {
//         displayCurrentDate();
        
//         // Event listener untuk form profil
//         document.getElementById('profil-form').addEventListener('submit', function(event) {
//             event.preventDefault();
//             alert('Profil berhasil diperbarui!');
//         });
        
//         // Event listener untuk form password
//         document.getElementById('password-form').addEventListener('submit', function(event) {
//             event.preventDefault();
//             alert('Password berhasil diubah!');
//         });
//     }
    
//     // Event listener untuk logout
//     const logoutBtn = document.getElementById('logout-btn');
//     if (logoutBtn) {
//         logoutBtn.addEventListener('click', handleLogout);
//     }
// });