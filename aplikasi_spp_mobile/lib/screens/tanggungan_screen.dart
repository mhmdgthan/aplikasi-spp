import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';
import '../services/api_service.dart';
import '../models/tanggungan_model.dart';
import 'bayar_screen.dart';

class TanggunganScreen extends StatefulWidget {
  const TanggunganScreen({super.key});

  @override
  State<TanggunganScreen> createState() => _TanggunganScreenState();
}

class _TanggunganScreenState extends State<TanggunganScreen> {
  bool _isLoading = true;
  List<TanggunganModel> _tanggunganList = [];
  Map<String, dynamic>? _summary;
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _loadTanggungan();
  }

  Future<void> _loadTanggungan() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final result = await ApiService.getTanggungan(authProvider.token!);

    if (mounted) {
      setState(() {
        _isLoading = false;
        if (result['success']) {
          _tanggunganList = result['tanggungan'];
          _summary = result['summary'];
          
          // Sort berurutan: tahun ASC, bulan ASC
          _tanggunganList.sort((a, b) {
            if (a.tahun != b.tahun) {
              return a.tahun.compareTo(b.tahun);
            }
            // Urut bulan
            const bulanOrder = {
              'Januari': 1, 'Februari': 2, 'Maret': 3, 'April': 4,
              'Mei': 5, 'Juni': 6, 'Juli': 7, 'Agustus': 8,
              'September': 9, 'Oktober': 10, 'November': 11, 'Desember': 12
            };
            return (bulanOrder[a.bulan] ?? 0).compareTo(bulanOrder[b.bulan] ?? 0);
          });
        } else {
          _errorMessage = result['message'];
        }
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Container(
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [
              Color(0xFF667eea),
              Color(0xFF764ba2),
            ],
          ),
        ),
        child: SafeArea(
          child: Column(
            children: [
              // App Bar
              Padding(
                padding: const EdgeInsets.all(16),
                child: Row(
                  children: [
                    IconButton(
                      icon: const Icon(Icons.arrow_back, color: Colors.white),
                      onPressed: () => Navigator.pop(context),
                    ),
                    const Text(
                      'Tagihan SPP',
                      style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                  ],
                ),
              ),

              // Content
              Expanded(
                child: Container(
                  decoration: const BoxDecoration(
                    color: Color(0xFFf7fafc),
                    borderRadius: BorderRadius.only(
                      topLeft: Radius.circular(30),
                      topRight: Radius.circular(30),
                    ),
                  ),
                  child: _isLoading
                      ? const Center(
                          child: CircularProgressIndicator(
                            valueColor: AlwaysStoppedAnimation<Color>(Color(0xFFf5576c)),
                          ),
                        )
                      : _errorMessage != null
                          ? Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  const Icon(Icons.error_outline, size: 60, color: Colors.red),
                                  const SizedBox(height: 16),
                                  Text(_errorMessage!),
                                  const SizedBox(height: 16),
                                  ElevatedButton(
                                    onPressed: _loadTanggungan,
                                    style: ElevatedButton.styleFrom(
                                      backgroundColor: const Color(0xFFf5576c),
                                    ),
                                    child: const Text('Coba Lagi'),
                                  ),
                                ],
                              ),
                            )
                          : RefreshIndicator(
                              onRefresh: _loadTanggungan,
                              color: const Color(0xFFf5576c),
                              child: SingleChildScrollView(
                                physics: const AlwaysScrollableScrollPhysics(),
                                child: Column(
                                  children: [
                                    const SizedBox(height: 24),

                                    // Summary Card
                                    if (_summary != null)
                                      Container(
                                        margin: const EdgeInsets.symmetric(horizontal: 24),
                                        padding: const EdgeInsets.all(24),
                                        decoration: BoxDecoration(
                                          gradient: const LinearGradient(
                                            colors: [Color(0xFFf093fb), Color(0xFFf5576c)],
                                          ),
                                          borderRadius: BorderRadius.circular(20),
                                          boxShadow: [
                                            BoxShadow(
                                              color: const Color(0xFFf5576c).withOpacity(0.3),
                                              blurRadius: 15,
                                              offset: const Offset(0, 5),
                                            ),
                                          ],
                                        ),
                                        child: Column(
                                          children: [
                                            const Text(
                                              'Total Belum Bayar',
                                              style: TextStyle(
                                                color: Colors.white70,
                                                fontSize: 14,
                                              ),
                                            ),
                                            const SizedBox(height: 12),
                                            Text(
                                              '${_summary!['total_belum_bayar']} Bulan',
                                              style: const TextStyle(
                                                color: Colors.white,
                                                fontSize: 36,
                                                fontWeight: FontWeight.bold,
                                              ),
                                            ),
                                            const SizedBox(height: 8),
                                            Text(
                                              'Rp ${_formatCurrency(_summary!['total_nominal'].toDouble())}',
                                              style: const TextStyle(
                                                color: Colors.white,
                                                fontSize: 20,
                                                fontWeight: FontWeight.w600,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),

                                    const SizedBox(height: 24),

                                    // List Tanggungan
                                    Padding(
                                      padding: const EdgeInsets.symmetric(horizontal: 24),
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Text(
                                            'Daftar Tagihan',
                                            style: TextStyle(
                                              fontSize: 18,
                                              fontWeight: FontWeight.bold,
                                              color: Color(0xFF2d3748),
                                            ),
                                          ),
                                          const SizedBox(height: 16),
                                          _tanggunganList.isEmpty
                                              ? const Center(
                                                  child: Padding(
                                                    padding: EdgeInsets.all(32),
                                                    child: Text('Tidak ada tanggungan'),
                                                  ),
                                                )
                                              : ListView.builder(
                                                  shrinkWrap: true,
                                                  physics: const NeverScrollableScrollPhysics(),
                                                  itemCount: _tanggunganList.length,
                                                  itemBuilder: (context, index) {
                                                    final item = _tanggunganList[index];
                                                    return _buildTanggunganCard(item);
                                                  },
                                                ),
                                        ],
                                      ),
                                    ),
                                    const SizedBox(height: 24),
                                  ],
                                ),
                              ),
                            ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTanggunganCard(TanggunganModel item) {
    final isLunas = item.isSudahBayar;
    
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        children: [
          Row(
            children: [
              // Icon Status
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  gradient: LinearGradient(
                    colors: isLunas 
                        ? [const Color(0xFF4facfe), const Color(0xFF00f2fe)]
                        : [const Color(0xFFf093fb), const Color(0xFFf5576c)],
                  ),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(
                  isLunas ? Icons.check_circle : Icons.warning,
                  color: Colors.white,
                  size: 28,
                ),
              ),
              const SizedBox(width: 16),
              
              // Detail
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      '${item.bulan} ${item.tahun}',
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                        color: Color(0xFF2d3748),
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      'Rp ${_formatCurrency(item.nominal)}',
                      style: const TextStyle(
                        fontSize: 14,
                        color: Color(0xFF718096),
                      ),
                    ),
                  ],
                ),
              ),
              
              // Status Badge
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                decoration: BoxDecoration(
                  gradient: LinearGradient(
                    colors: isLunas 
                        ? [const Color(0xFF4facfe), const Color(0xFF00f2fe)]
                        : [const Color(0xFFf093fb), const Color(0xFFf5576c)],
                  ),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Text(
                  isLunas ? 'Lunas' : 'Belum Bayar',
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 12,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            ],
          ),
          
          // Tombol Bayar (hanya untuk yang belum bayar)
          if (!isLunas) ...[
            const SizedBox(height: 12),
            const Divider(),
            const SizedBox(height: 8),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => BayarScreen(tanggungan: item),
                    ),
                  ).then((_) {
                    // Refresh data setelah bayar
                    _loadTanggungan();
                  });
                },
                icon: const Icon(Icons.payment),
                label: const Text('Bayar Sekarang'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF667eea),
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 12),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(10),
                  ),
                ),
              ),
            ),
          ],
        ],
      ),
    );
  }

  String _formatCurrency(double amount) {
    return amount.toStringAsFixed(0).replaceAllMapped(
      RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'),
      (Match m) => '${m[1]}.',
    );
  }
}