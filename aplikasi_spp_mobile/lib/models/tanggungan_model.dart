class TanggunganModel {
  final int id;
  final String nisn;
  final String bulan;
  final int tahun;
  final String status;
  final int idSpp;
  final double nominal;
  final DateTime? createdAt;

  TanggunganModel({
    required this.id,
    required this.nisn,
    required this.bulan,
    required this.tahun,
    required this.status,
    required this.idSpp,
    required this.nominal,
    this.createdAt,
  });

  factory TanggunganModel.fromJson(Map<String, dynamic> json) {
    return TanggunganModel(
      id: json['id'],
      nisn: json['nisn'] ?? '',
      bulan: json['bulan'] ?? '',
      tahun: json['tahun'],
      status: json['status'] ?? 'belum_bayar',
      idSpp: json['id_spp'],
      nominal: double.parse(json['nominal'].toString()),
      createdAt: json['created_at'] != null 
          ? DateTime.parse(json['created_at']) 
          : null,
    );
  }

  bool get isBelumBayar => status == 'belum_bayar';
  bool get isSudahBayar => status == 'lunas';
}

class RiwayatPembayaranModel {
  final int id;
  final String nisn;
  final String tglBayar;
  final String bulanDibayar;
  final int tahunDibayar;
  final double jumlahBayar;
  final PetugasModel? petugas;
  final DateTime? createdAt;

  RiwayatPembayaranModel({
    required this.id,
    required this.nisn,
    required this.tglBayar,
    required this.bulanDibayar,
    required this.tahunDibayar,
    required this.jumlahBayar,
    this.petugas,
    this.createdAt,
  });

  factory RiwayatPembayaranModel.fromJson(Map<String, dynamic> json) {
    return RiwayatPembayaranModel(
      id: json['id'],
      nisn: json['nisn'] ?? '',
      tglBayar: json['tgl_bayar'] ?? '',
      bulanDibayar: json['bulan_dibayar'] ?? '',
      tahunDibayar: json['tahun_dibayar'],
      jumlahBayar: double.parse(json['jumlah_bayar'].toString()),
      petugas: json['petugas'] != null 
          ? PetugasModel.fromJson(json['petugas']) 
          : null,
      createdAt: json['created_at'] != null 
          ? DateTime.parse(json['created_at']) 
          : null,
    );
  }
}

class PetugasModel {
  final String nama;

  PetugasModel({required this.nama});

  factory PetugasModel.fromJson(Map<String, dynamic> json) {
    return PetugasModel(
      nama: json['nama'] ?? 'Petugas',
    );
  }
}