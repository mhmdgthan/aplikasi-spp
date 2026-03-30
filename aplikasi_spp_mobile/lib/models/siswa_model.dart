class SiswaModel {
  final int id;
  final String nisn;
  final String nis;
  final String nama;
  final String? alamat;
  final String? noTelp;
  final KelasModel? kelas;
  final SppModel? spp;

  SiswaModel({
    required this.id,
    required this.nisn,
    required this.nis,
    required this.nama,
    this.alamat,
    this.noTelp,
    this.kelas,
    this.spp,
  });

  factory SiswaModel.fromJson(Map<String, dynamic> json) {
    return SiswaModel(
      id: json['id'],
      nisn: json['nisn'] ?? '',
      nis: json['nis'] ?? '',
      nama: json['nama'] ?? '',
      alamat: json['alamat'],
      noTelp: json['no_telp'],
      kelas: json['kelas'] != null ? KelasModel.fromJson(json['kelas']) : null,
      spp: json['spp'] != null ? SppModel.fromJson(json['spp']) : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'nisn': nisn,
      'nis': nis,
      'nama': nama,
      'alamat': alamat,
      'no_telp': noTelp,
      'kelas': kelas?.toJson(),
      'spp': spp?.toJson(),
    };
  }
}

class KelasModel {
  final int id;
  final String namaKelas;
  final String kompetensiKeahlian;

  KelasModel({
    required this.id,
    required this.namaKelas,
    required this.kompetensiKeahlian,
  });

  factory KelasModel.fromJson(Map<String, dynamic> json) {
    return KelasModel(
      id: json['id'],
      namaKelas: json['nama_kelas'] ?? '',
      kompetensiKeahlian: json['kompetensi_keahlian'] ?? '',
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'nama_kelas': namaKelas,
      'kompetensi_keahlian': kompetensiKeahlian,
    };
  }
}

class SppModel {
  final int id;
  final int tahun;
  final double nominal;

  SppModel({
    required this.id,
    required this.tahun,
    required this.nominal,
  });

  factory SppModel.fromJson(Map<String, dynamic> json) {
    return SppModel(
      id: json['id'],
      tahun: json['tahun'],
      nominal: double.parse(json['nominal'].toString()),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'tahun': tahun,
      'nominal': nominal,
    };
  }
}