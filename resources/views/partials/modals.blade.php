<!-- Detail Modal (PDP) -->
<div id="detailModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('detailModal')">
    <div class="modal liquid-glass-surface" style="max-width:640px;">
        <div class="modal-header"><h3 id="detailTitle">Detail Produk</h3><button class="btn btn-sm" onclick="closeModal('detailModal')">✕</button></div>
        <div id="detailBody" style="display:flex; flex-direction:column; gap:10px;"></div>
    </div>
</div>

<!-- Auth Modal (Login, Register, OTP/Lupa Password) -->
<div id="authModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('authModal')">
    <div class="modal liquid-glass-surface">
        <div class="modal-header"><h3 id="authTitle">Masuk ke TaniNiaga</h3><button class="btn btn-sm" onclick="closeModal('authModal')">✕</button></div>
        <div style="display:flex; gap:6px; margin-bottom:10px; flex-wrap:wrap;">
            <button class="btn btn-sm btn-primary" onclick="switchAuthTab('login')">Login</button>
            <button class="btn btn-sm" onclick="switchAuthTab('register')">Register</button>
            <button class="btn btn-sm" onclick="switchAuthTab('otp')">Lupa Password / OTP</button>
        </div>
        <div id="demoQuick" style="margin-bottom:10px; font-size:0.78rem; color:var(--muted);">
            Akun demo (password: <code>password123</code>):
            <div style="display:flex; gap:6px; margin-top:5px; flex-wrap:wrap;">
                <button type="button" class="btn btn-sm" onclick="fillDemo('petani@tani.id','manage')">Admin (Petani)</button>
                <button type="button" class="btn btn-sm" onclick="fillDemo('pembeli@tani.id','buyer')">Pembeli</button>
                <button type="button" class="btn btn-sm" onclick="fillDemo('admin@tani.id','manage')">Super Admin</button>
            </div>
        </div>
        <form onsubmit="submitAuth(event)">
            <div id="registerFields" style="display:none;">
                <div class="form-group"><label>Nama Lengkap</label><input type="text" id="authName"></div>
                <div class="form-group"><label>Peran</label><select id="authRole"><option value="petani">Penjual / Kelompok Tani</option><option value="pembeli">Pembeli</option></select></div>
            </div>
            <div class="form-group"><label>Email</label><input type="email" id="authEmail" required></div>
            <div id="passwordField" class="form-group"><label>Password</label><input type="password" id="authPassword"></div>
            <div id="confirmField" class="form-group" style="display:none;"><label>Konfirmasi Password</label><input type="password" id="authPasswordConfirm"></div>
            <div id="otpFields" style="display:none;">
                <div class="form-group"><button type="button" class="btn btn-sm btn-accent" onclick="requestSandboxOtp()">Kirim Kode OTP</button></div>
                <div class="form-group"><label>Kode OTP</label><input type="text" id="authOtp" placeholder="6 digit OTP"></div>
                <div class="form-group"><label>Password Baru (Opsional)</label><input type="password" id="authNewPassword"></div>
            </div>
            <div id="modeField" class="form-group"><label>Mode Token</label><select id="authMode"><option value="manage">manage</option><option value="buyer">buyer</option><option value="read">read</option></select></div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Kirim</button>
        </form>
    </div>
</div>

<!-- Profile & KYC Modal -->
<div id="profileModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('profileModal')">
    <div class="modal liquid-glass-surface">
        <div class="modal-header"><h3>👤 Profil &amp; Verifikasi KYC</h3><button class="btn btn-sm" onclick="closeModal('profileModal')">✕</button></div>
        <form onsubmit="submitProfile(event)">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <img id="profAvatarPreview" class="profile-avatar-preview" src="" alt="">
                <div style="flex:1;"><label style="font-size:0.78rem; color:var(--muted);">Ganti Foto Profil</label><input type="file" id="profAvatarFile" accept="image/*" onchange="previewAvatar(event)"></div>
            </div>
            <div class="form-group"><label>Nama Lengkap</label><input type="text" id="profName" required></div>
            <div class="form-group"><label>No. Telepon</label><input type="text" id="profPhone"></div>
            <div class="form-group"><label>Alamat</label><textarea id="profAddress" rows="2"></textarea></div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Profil</button>
        </form>
        <form onsubmit="submitKyc(event)" style="margin-top:14px; padding-top:12px; border-top:1px solid rgba(255,255,255,0.16);">
            <div id="kycStatusLabel" style="font-size:0.78rem; color:var(--gold); margin-bottom:8px; font-weight:700;"></div>
            <div class="form-group"><label>Nama Toko / Kelompok Tani</label><input type="text" id="kycStoreName" required placeholder="Contoh: AgroTani Makmur"></div>
            <div class="form-group"><label>No. KTP / NIB Izin Usaha</label><input type="text" id="kycDoc" required placeholder="3213xxxxxxxxxxxx"></div>
            <button type="submit" class="btn btn-accent btn-sm" style="width:100%; justify-content:center;">Ajukan Verifikasi KYC</button>
        </form>
    </div>
</div>

<!-- Product Modal -->
<div id="productModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('productModal')">
    <div class="modal liquid-glass-surface">
        <div class="modal-header"><h3 id="productModalTitle">Tambah Produk</h3><button class="btn btn-sm" onclick="closeModal('productModal')">✕</button></div>
        <form onsubmit="submitProduct(event)">
            <input type="hidden" id="prodId">
            <div class="form-group"><label>Nama Produk</label><input type="text" id="prodName" required></div>
            <div class="form-row">
                <div class="form-group"><label>Kategori</label><select id="prodCategory" onchange="toggleHarvestFields()"><option value="alat_pertanian">Alat Pertanian</option><option value="hasil_pertanian">Hasil Pertanian</option></select></div>
                <div class="form-group"><label>Subkategori</label><select id="prodSubcategory"><option value="alat_berat">Alat Berat</option><option value="mesin_panen">Mesin Panen</option><option value="irigasi">Irigasi</option><option value="pupuk_pestisida">Pupuk &amp; Pestisida</option><option value="benih">Benih</option><option value="beras_palawija">Beras &amp; Palawija</option><option value="hortikultura">Hortikultura</option></select></div>
            </div>
            <div id="harvestShelfFields" style="display:none; padding:10px 12px; border-radius:12px; background:rgba(16,185,129,0.12); border:1px solid rgba(16,185,129,0.35); margin-bottom:10px;">
                <div style="font-size:0.78rem; font-weight:700; color:#86EFAC; margin-bottom:6px;">🕒 Pelacak Masa Simpan &amp; Kedaluwarsa Panen</div>
                <div class="form-row">
                    <div class="form-group"><label>Tanggal &amp; Jam Panen</label><input type="datetime-local" id="prodHarvestDate"></div>
                    <div class="form-group"><label>Kondisi Penyimpanan</label><select id="prodStorageCondition"><option value="suhu_ruang">Suhu Ruang (1x)</option><option value="gudang_kering">Gudang Kering (1.2x)</option><option value="cold_storage">Cold Storage (1.5x)</option></select></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Estimasi Masa Simpan (Hari)</label><input type="number" id="prodShelfLifeDays" min="1" max="730" value="7"></div>
                    <div class="form-group"><label>Kode Batch Panen</label><input type="text" id="prodBatchCode" placeholder="Contoh: BATCH-CB-012"></div>
                </div>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <span style="font-size:0.72rem; color:var(--muted); align-self:center;">Preset:</span>
                    <button type="button" class="btn btn-sm" onclick="setShelfPreset(3)">3 Hari</button>
                    <button type="button" class="btn btn-sm" onclick="setShelfPreset(7)">7 Hari</button>
                    <button type="button" class="btn btn-sm" onclick="setShelfPreset(14)">14 Hari</button>
                    <button type="button" class="btn btn-sm" onclick="setShelfPreset(30)">30 Hari</button>
                    <button type="button" class="btn btn-sm" onclick="setShelfPreset(90)">90 Hari</button>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Kondisi</label><select id="prodCondition"><option value="baru">Baru</option><option value="bekas">Bekas</option><option value="segar">Segar</option><option value="olahan">Olahan</option></select></div>
                <div class="form-group"><label>Satuan</label><input type="text" id="prodUnit" required placeholder="unit / kg"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Harga Jual (Rp)</label><input type="number" id="prodPrice" required min="100"></div>
                <div class="form-group"><label>Harga Coret (Opsional)</label><input type="number" id="prodOriginalPrice" min="100"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Stok</label><input type="number" id="prodStock" required min="0"></div>
                <div class="form-group"><label>Lokasi</label><input type="text" id="prodLocation"></div>
            </div>
            <div class="form-group"><label>Upload Gambar</label><input type="file" id="prodImageFile" accept="image/*"></div>
            <div class="form-group"><label>Atau URL Gambar</label><input type="text" id="prodImageUrl"></div>
            <div class="form-group"><label>Deskripsi</label><textarea id="prodDesc" rows="2"></textarea></div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Produk</button>
        </form>
    </div>
</div>

<!-- Smart Cart Modal -->
<div id="cartModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('cartModal')">
    <div class="modal" style="max-width:600px;">
        <div class="modal-header"><h3>🛒 Smart Cart (Per Toko)</h3><button class="btn btn-sm" onclick="closeModal('cartModal')">✕</button></div>
        <div id="cartItemsList" style="margin-bottom:12px;"></div>
        <div id="cartTotalBar" style="display:flex; justify-content:space-between; font-weight:800; font-size:1rem; margin-bottom:12px; color:var(--gold);"></div>
        <div id="checkoutForm"><button type="button" class="btn btn-accent" style="width:100%; justify-content:center;" onclick="goToPayment()">Checkout Sekarang →</button></div>
    </div>
</div>

<!-- Payment & Escrow Checkout Modal (2-Column Asymmetric Split + Stepper) -->
<div id="paymentModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('paymentModal')">
    <div class="modal liquid-glass-surface" style="max-width:860px;">
        <div class="modal-header"><h3>💳 Checkout Escrow &amp; Logistik Adaptif</h3><button class="btn btn-sm" onclick="closeModal('paymentModal')">✕</button></div>
        <div class="stepper">
            <span class="active">1. Alamat &amp; Kurir</span>
            <span class="active">2. Pembayaran Escrow</span>
            <span>3. Konfirmasi</span>
        </div>
        <form onsubmit="submitPayment(event)">
            <div class="checkout-split">
                <div>
                    <div class="form-row">
                        <div class="form-group"><label>Pilih Alamat Tersimpan</label><select id="payAddressSelect" onchange="onAddressSelectChange()"></select></div>
                        <div class="form-group"><label>Provinsi Tujuan</label><select id="payProvince" onchange="recalcCheckoutTotals()"><option value="Jawa Barat">Jawa Barat</option><option value="Jawa Tengah">Jawa Tengah</option><option value="Jawa Timur">Jawa Timur</option><option value="DI Yogyakarta">DI Yogyakarta</option><option value="Aceh">Aceh</option></select></div>
                    </div>
                    <div class="form-group">
                        <label>Alamat Tujuan Pengiriman</label>
                        <textarea id="payAddress" required rows="2"></textarea>
                        <label class="check-inline" style="margin-top:4px;"><input type="checkbox" id="confirmAddressCheck" required> Saya pastikan alamat tujuan sudah benar</label>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Opsi Kurir</label><select id="payLogisticsMode" onchange="recalcCheckoutTotals()"><option value="standard">Standar / Kargo Truk</option><option value="instant">Instan / Same-Day</option></select></div>
                        <div class="form-group"><label>Kode Voucher (PANENRAYA10)</label><div style="display:flex;gap:4px;"><input type="text" id="payVoucherCode" placeholder="Kode Promo"><button type="button" class="btn btn-sm btn-primary" onclick="applyVoucherCode()">Pakai</button></div></div>
                    </div>
                    <div class="form-group">
                        <label>Metode Pembayaran (Rekening Bersama / Escrow)</label>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                            <label class="pay-option"><input type="radio" name="payMethod" value="qris" checked onchange="togglePayView()"><div><strong>📱 QRIS</strong></div></label>
                            <label class="pay-option"><input type="radio" name="payMethod" value="va_bank" onchange="togglePayView()"><div><strong>🏦 Virtual Account</strong></div></label>
                            <label class="pay-option"><input type="radio" name="payMethod" value="cod" onchange="togglePayView()"><div><strong>🚚 COD</strong></div></label>
                            <label class="pay-option"><input type="radio" name="payMethod" value="paylater_tani" onchange="togglePayView()"><div><strong>🌾 PayLater Tani</strong></div></label>
                        </div>
                        <div id="qrisPreview" class="qris-box"><div style="font-weight:800;font-size:0.84rem;">QRIS TaniNiaga Escrow</div><div id="qrisAmount" class="tabular" style="font-weight:700;color:#15803d;margin-top:4px;"></div></div>
                        <div id="vaPreview" style="display:none;margin-top:8px;padding:10px;border-radius:10px;background:rgba(59,130,246,0.2);font-size:0.82rem;">🏦 VA Bank Mandiri / BRI: <strong class="tabular">8800-1234-5678-901</strong></div>
                        <div id="codPreview" style="display:none;margin-top:8px;padding:10px;border-radius:10px;background:rgba(245,158,11,0.2);font-size:0.82rem;">💵 Bayar tunai ke kurir saat barang tiba.</div>
                        <div id="paylaterPreview" style="display:none;margin-top:8px;padding:10px;border-radius:10px;background:rgba(16,185,129,0.2);font-size:0.82rem;">🌾 Tempo Panen 30 Hari khusus Mitra Terverifikasi KYC.</div>
                    </div>
                </div>
                <div class="checkout-sticky">
                    <strong style="display:block; margin-bottom:8px;">Ringkasan Pesanan</strong>
                    <div id="paymentSummary" class="tabular" style="font-size:0.82rem; color:var(--muted); margin-bottom:12px;"></div>
                    <div style="display:flex; gap:8px;">
                        <button type="button" class="btn" style="flex:1;justify-content:center;" onclick="closeModal('paymentModal');openCartModal();">← Kembali</button>
                        <button type="submit" class="btn btn-primary" style="flex:2;justify-content:center;">Bayar &amp; Pesan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Wishlist Modal -->
<div id="wishlistModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('wishlistModal')">
    <div class="modal liquid-glass-surface"><div class="modal-header"><h3>❤️ Produk Favorit</h3><button class="btn btn-sm" onclick="closeModal('wishlistModal')">✕</button></div><div id="wishlistList"></div></div>
</div>

<!-- Riwayat Transaksi Modal -->
<div id="ordersModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('ordersModal')">
    <div class="modal liquid-glass-surface" style="max-width:980px;">
        <div class="modal-header"><h3>📜 Riwayat Transaksi &amp; Lacak Pesanan</h3><div style="display:flex;gap:8px;"><button class="btn btn-sm" onclick="loadOrders()">↻ Refresh</button><button class="btn btn-sm" onclick="closeModal('ordersModal')">✕</button></div></div>
        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px;" id="orderFilterTabs">
            <button class="btn btn-sm btn-primary" onclick="setOrderFilter(this,'')">Semua</button>
            <button class="btn btn-sm" onclick="setOrderFilter(this,'pending')">⏳ Belum Dibayar</button>
            <button class="btn btn-sm" onclick="setOrderFilter(this,'paid')">📦 Diproses</button>
            <button class="btn btn-sm" onclick="setOrderFilter(this,'shipped')">🚚 Dikirim</button>
            <button class="btn btn-sm" onclick="setOrderFilter(this,'completed')">✅ Sudah Tiba</button>
            <button class="btn btn-sm" onclick="setOrderFilter(this,'cancelled')">✕ Dibatalkan</button>
        </div>
        <div class="table-wrap liquid-glass-surface"><table><thead><tr><th>ID</th><th>Tanggal</th><th>Produk</th><th>Pembeli</th><th class="num">Total</th><th class="center">Tracking &amp; Status</th><th>Aksi</th></tr></thead><tbody id="ordersBody"></tbody></table></div>
    </div>
</div>

<!-- Review & Dispute Modals -->
<div id="reviewModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('reviewModal')">
    <div class="modal liquid-glass-surface"><div class="modal-header"><h3>⭐ Beri Ulasan</h3><button class="btn btn-sm" onclick="closeModal('reviewModal')">✕</button></div>
        <form onsubmit="submitReview(event)"><input type="hidden" id="revOrderId"><p id="revProdName" style="font-weight:700;margin-bottom:6px;"></p>
            <div class="star-picker" id="starPicker"><button type="button" class="star-btn active" onclick="setRating(1)">⭐</button><button type="button" class="star-btn active" onclick="setRating(2)">⭐</button><button type="button" class="star-btn active" onclick="setRating(3)">⭐</button><button type="button" class="star-btn active" onclick="setRating(4)">⭐</button><button type="button" class="star-btn active" onclick="setRating(5)">⭐</button></div>
            <input type="hidden" id="revRating" value="5"><div class="form-group"><textarea id="revComment" rows="3" placeholder="Tulis ulasan Anda..."></textarea></div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Kirim Ulasan</button>
        </form>
    </div>
</div>

<div id="disputeModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('disputeModal')">
    <div class="modal liquid-glass-surface"><div class="modal-header"><h3>⚖️ Ajukan Komplain / Retur</h3><button class="btn btn-sm" onclick="closeModal('disputeModal')">✕</button></div>
        <form onsubmit="submitDispute(event)"><input type="hidden" id="disputeOrderId">
            <div class="form-group"><label>Alasan Komplain</label><input type="text" id="disputeReason" required placeholder="Barang rusak / tidak sesuai"></div>
            <div class="form-group"><label>Deskripsi Detail</label><textarea id="disputeDesc" required rows="3" placeholder="Jelaskan kendala barang..."></textarea></div>
            <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;">Kirim Komplain ke Admin</button>
        </form>
    </div>
</div>

<!-- Live Chat & RFQ Modal -->
<div id="chatModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('chatModal')">
    <div class="modal" style="max-width:620px;">
        <div class="modal-header"><h3>💬 Live Chat &amp; Nego RFQ</h3><button class="btn btn-sm" onclick="closeModal('chatModal')">✕</button></div>
        <div id="chatPeers" style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px;"></div>
        <div id="chatRfqBanner" style="display:none;padding:6px 10px;border-radius:12px;background:rgba(245,158,11,0.22);font-size:0.8rem;margin-bottom:8px;"></div>
        <div id="chatMessages" style="max-height:240px;overflow-y:auto;padding:8px;border-radius:16px;background:rgba(0,0,0,0.25);margin-bottom:10px;"></div>
        <form onsubmit="sendChatMessage(event)">
            <input type="hidden" id="chatProdId">
            <div class="form-row"><div class="form-group"><input type="number" id="chatOfferPrice" placeholder="Harga Nego/unit (opsional)"></div><div class="form-group"><input type="number" id="chatOfferQty" placeholder="Qty Partai (opsional)"></div></div>
            <div style="display:flex;gap:6px;"><input type="text" id="chatMsgInput" required placeholder="Tulis pesan atau penawaran..."><button type="submit" class="btn btn-primary">Kirim</button></div>
        </form>
    </div>
</div>

<!-- Seller Center Modal -->
<div id="reportsModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('reportsModal')">
    <div class="modal liquid-glass-surface" style="max-width:1040px;">
        <div class="modal-header">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <h3>📊 Seller Center &amp; Harvest Shelf-Life Tracker</h3>
                <span class="live-telemetry-pill"><span class="live-telemetry-dot"></span> LIVE MONITORING AKTIF</span>
            </div>
            <button class="btn btn-sm" onclick="closeModal('reportsModal')">✕</button>
        </div>
        <div id="shelfAlertBanner" class="shelf-alert-banner" style="display:none;"></div>
        <div id="shelfKpiGrid" class="shelf-kpi-grid"></div>
        <div style="margin-bottom:14px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;flex-wrap:wrap;gap:6px;">
                <strong style="font-size:0.86rem;">⏳ Pemantauan Kesegaran &amp; Masa Simpan Hasil Panen (Real-Time)</strong>
                <div style="display:flex;gap:4px;">
                    <button type="button" class="btn btn-sm" onclick="setShelfZoneFilter('all')">Semua</button>
                    <button type="button" class="btn btn-sm" onclick="setShelfZoneFilter('safe')">Aman</button>
                    <button type="button" class="btn btn-sm" onclick="setShelfZoneFilter('warning')">Waspada</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="setShelfZoneFilter('critical')">Kritis &lt;72j</button>
                </div>
            </div>
            <div class="table-wrap liquid-glass-surface" style="max-height:280px;">
                <table>
                    <thead><tr><th>Komoditas &amp; Batch</th><th>Sisa Stok</th><th>Panen &amp; EXP</th><th>Sisa Masa Simpan (Live)</th><th class="center">Status Risiko</th><th>Aksi Cepat</th></tr></thead>
                    <tbody id="shelfTrackerBody"></tbody>
                </table>
            </div>
        </div>
        <div id="reportStats" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:8px;margin-bottom:12px;"></div>
        <div style="margin-bottom:12px;"><div style="font-size:0.78rem;color:var(--muted);margin-bottom:4px;">Grafik Pendapatan Harian</div><div id="sellerChart" style="display:flex;align-items:flex-end;gap:6px;height:90px;padding:8px;border-radius:14px;background:rgba(0,0,0,0.22);"></div></div>
        <div style="margin-bottom:12px;"><button type="button" class="btn btn-primary btn-sm" onclick="downloadCsvReport()">⬇ Ekspor Laporan CSV</button></div>
        <form onsubmit="submitWithdrawal(event)" style="padding-top:10px;border-top:1px solid rgba(255,255,255,0.16);">
            <div class="form-row"><div class="form-group"><label>Jumlah Tarik (Rp)</label><input type="number" id="wdAmount" min="10000" required></div><div class="form-group"><label>Bank / E-Wallet</label><input type="text" id="wdBank" required></div></div>
            <div class="form-group"><label>No. Rekening</label><input type="text" id="wdAccount" required></div>
            <button type="submit" class="btn btn-accent" style="width:100%;justify-content:center;">Ajukan Penarikan Saldo</button>
        </form>
        <div id="wdList" style="margin-top:10px;font-size:0.8rem;"></div>
    </div>
</div>

<!-- Super Admin Modal -->
<div id="adminModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('adminModal')">
    <div class="modal liquid-glass-surface" style="max-width:740px;">
        <div class="modal-header"><h3>🛡️ Super Admin Center</h3><button class="btn btn-sm" onclick="closeModal('adminModal')">✕</button></div>
        <div style="margin-bottom:12px;"><strong>Verifikasi KYC Penjual</strong><div id="adminKycList" style="font-size:0.82rem;margin-top:4px;"></div></div>
        <div style="margin-bottom:12px;"><strong>Pusat Resolusi Sengketa (Dispute Escrow)</strong><div id="adminDisputeList" style="font-size:0.82rem;margin-top:4px;"></div></div>
        <div style="margin-bottom:12px;"><strong>Persetujuan Pencairan Dana (Withdrawal)</strong><div id="adminWdList" style="font-size:0.82rem;margin-top:4px;"></div></div>
        <div><strong>Buku Besar Escrow (Escrow Ledger)</strong><div id="adminEscrowList" style="font-size:0.82rem;margin-top:4px;"></div></div>
    </div>
</div>
