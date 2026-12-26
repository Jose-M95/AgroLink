
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<?php
$tipo = $perfil['tipo'] ?? '';
$nome = $perfil['nome'] ?? 'Utilizador';
$reputacao = (float) ($perfil['reputacao'] ?? 5.0);

$tipos = [
    'produtor' => ['label' => 'Produtor agrícola', 'icon' => 'bi-flower1'],
    'empresa' => ['label' => 'Empresa / Comprador', 'icon' => 'bi-building'],
    'camionista' => ['label' => 'Camionista profissional', 'icon' => 'bi-truck']
];

$tipoInfo = $tipos[$tipo] ?? ['label' => 'Utilizador', 'icon' => 'bi-person'];

if ($tipo === 'produtor') {
    $totalPrincipal = $stats['total_produtos'] ?? 0;
    $labelPrincipal = 'Produtos publicados';
    $totalConcluido = $stats['total_vendas'] ?? 0;
    $labelConcluido = 'Vendas concluídas';
} elseif ($tipo === 'empresa') {
    $totalPrincipal = $stats['total_compras'] ?? 0;
    $labelPrincipal = 'Compras realizadas';
    $totalConcluido = $stats['total_compras'] ?? 0;
    $labelConcluido = 'Pedidos entregues';
} else {
    $totalPrincipal = $stats['total_fretes'] ?? 0;
    $labelPrincipal = 'Fretes realizados';
    $totalConcluido = $stats['total_fretes'] ?? 0;
    $labelConcluido = 'Entregas concluídas';
}

$foto = !empty($perfil['foto_perfil'])
    ? 'http://localhost/agrolink/public/' . ltrim($perfil['foto_perfil'], '/')
    : null;

$dataRegisto = !empty($perfil['created_at'])
    ? date('d/m/Y', strtotime($perfil['created_at']))
    : 'Não disponível';
?>

<style>
/* =========================================
   AGROLINK - PERFIL PROFISSIONAL
========================================= */

.profile-page {
    max-width: 1120px;
    margin: 30px auto 50px;
    padding: 0 18px;
    color: #26352d;
}

.profile-page * {
    box-sizing: border-box;
}

.profile-page .profile-hero {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid #e8eee9;
    box-shadow: 0 8px 30px rgba(24, 55, 37, .06);
}

.profile-page .profile-cover {
    min-height: 175px;
    background: linear-gradient(115deg, #123d29, #187448 65%, #2a9661);
    position: relative;
    overflow: hidden;
}

.profile-page .profile-cover::before,
.profile-page .profile-cover::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
}

.profile-page .profile-cover::before {
    width: 300px;
    height: 300px;
    right: 8%;
    top: -190px;
}

.profile-page .profile-cover::after {
    width: 220px;
    height: 220px;
    right: 22%;
    bottom: -175px;
}

.profile-page .cover-brand {
    position: absolute;
    top: 25px;
    left: 30px;
    color: #fff;
}

.profile-page .cover-brand small {
    display: block;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    opacity: .75;
    margin-bottom: 5px;
}

.profile-page .cover-brand strong {
    font-size: 19px;
    font-weight: 800;
}

.profile-page .cover-icon {
    position: absolute;
    right: 55px;
    top: 35px;
    color: rgba(255,255,255,.13);
    font-size: 100px;
}

.profile-page .profile-body {
    padding: 0 35px 30px;
}

.profile-page .profile-main {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 25px;
    margin-top: -62px;
    position: relative;
}

.profile-page .profile-identity {
    display: flex;
    align-items: flex-end;
    gap: 20px;
    min-width: 0;
}

.profile-page .avatar-wrapper {
    position: relative;
    flex-shrink: 0;
}

.profile-page .profile-avatar {
    width: 126px;
    height: 126px;
    border-radius: 22px;
    border: 5px solid #fff;
    background: #eaf2ed;
    object-fit: cover;
    box-shadow: 0 5px 20px rgba(0,0,0,.12);
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-page .avatar-placeholder {
    font-size: 48px;
    color: #8ba596;
}

.profile-page .avatar-upload {
    position: absolute;
    bottom: -8px;
    right: -8px;
    width: 39px;
    height: 39px;
    border: 3px solid #fff;
    border-radius: 12px;
    background: #16834e;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: .2s;
}

.profile-page .avatar-upload:hover {
    background: #10653c;
    transform: translateY(-2px);
}

.profile-page .avatar-upload input {
    display: none;
}

.profile-page .identity-info {
    padding-bottom: 5px;
    min-width: 0;
}

.profile-page .identity-info h1 {
    font-size: 27px;
    font-weight: 800;
    color: #1d3025;
    margin: 9px 0 5px;
    overflow-wrap: anywhere;
}

.profile-page .profile-subtitle {
    font-size: 13px;
    color: #77867c;
    margin: 0;
}

.profile-page .profile-role {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #fff2e6;
    color: #b9681d;
    border-radius: 30px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .3px;
}

.profile-page .profile-actions {
    display: flex;
    gap: 10px;
    padding-bottom: 5px;
    flex-wrap: wrap;
}

.profile-page .profile-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.profile-page .profile-btn-primary {
    color: #fff;
    background: #16834e;
    border: 1px solid #16834e;
}

.profile-page .profile-btn-primary:hover {
    background: #10663c;
    color: #fff;
}

.profile-page .profile-btn-light {
    color: #53645a;
    background: #fff;
    border: 1px solid #e0e8e2;
}

.profile-page .profile-btn-light:hover {
    background: #f4f8f5;
    color: #16834e;
}

.profile-page .profile-divider {
    border: 0;
    border-top: 1px solid #edf1ee;
    margin: 28px 0;
}

.profile-page .section-label {
    color: #8a978e;
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 800;
    letter-spacing: 1.1px;
    margin-bottom: 17px;
}

.profile-page .info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 35px;
}

.profile-page .info-item {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.profile-page .info-icon {
    width: 43px;
    height: 43px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.profile-page .icon-green {
    color: #16834e;
    background: #eaf6ef;
}

.profile-page .icon-blue {
    color: #3678b9;
    background: #edf4fc;
}

.profile-page .icon-orange {
    color: #c47a32;
    background: #fff4e9;
}

.profile-page .icon-purple {
    color: #8064bd;
    background: #f3effb;
}

.profile-page .info-content {
    min-width: 0;
}

.profile-page .info-content small {
    display: block;
    color: #98a39b;
    font-size: 11px;
    margin-bottom: 4px;
}

.profile-page .info-content strong {
    display: block;
    color: #34483b;
    font-size: 13px;
    font-weight: 650;
    overflow-wrap: anywhere;
}

.profile-page .bio-box {
    margin-top: 28px;
    padding: 19px 21px;
    background: #f6f9f7;
    border: 1px solid #eaf0eb;
    border-radius: 14px;
}

.profile-page .bio-box h3 {
    font-size: 13px;
    font-weight: 800;
    color: #34483b;
    margin-bottom: 9px;
}

.profile-page .bio-box p {
    color: #748078;
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

.profile-page .activity-heading {
    margin: 30px 0 17px;
}

.profile-page .activity-heading h2 {
    font-size: 20px;
    font-weight: 800;
    color: #26382d;
    margin-bottom: 5px;
}

.profile-page .activity-heading p {
    color: #89958d;
    font-size: 13px;
    margin: 0;
}

.profile-page .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
}

.profile-page .stat-card {
    background: #fff;
    border: 1px solid #e9efea;
    border-radius: 17px;
    padding: 22px;
    box-shadow: 0 5px 20px rgba(24,55,37,.035);
    transition: .2s;
}

.profile-page .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(24,55,37,.08);
}

.profile-page .stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.profile-page .stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.profile-page .stat-tag {
    color: #a1aaa4;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.profile-page .stat-number {
    font-size: 30px;
    line-height: 1;
    color: #26382d;
    font-weight: 800;
    margin-bottom: 8px;
}

.profile-page .stat-label {
    font-size: 12px;
    color: #87938a;
    margin: 0;
}

.profile-page .rating-stars {
    color: #efa928;
    font-size: 12px;
    margin-top: 9px;
    letter-spacing: 2px;
}

.profile-page .security-card {
    margin-top: 22px;
    background: #fff;
    border: 1px solid #e9efea;
    border-radius: 17px;
    padding: 21px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.profile-page .security-info {
    display: flex;
    align-items: center;
    gap: 14px;
}

.profile-page .security-info h3 {
    color: #34483b;
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 4px;
}

.profile-page .security-info p {
    color: #929d95;
    font-size: 12px;
    margin: 0;
}

@media (max-width: 768px) {
    .profile-page {
        margin-top: 18px;
        padding: 0 12px;
    }

    .profile-page .profile-cover {
        min-height: 135px;
    }

    .profile-page .profile-body {
        padding: 0 20px 24px;
    }

    .profile-page .profile-main {
        flex-direction: column;
        align-items: flex-start;
        margin-top: -52px;
    }

    .profile-page .profile-identity {
        align-items: flex-end;
        gap: 14px;
    }

    .profile-page .profile-avatar {
        width: 105px;
        height: 105px;
    }

    .profile-page .identity-info h1 {
        font-size: 21px;
    }

    .profile-page .profile-actions {
        width: 100%;
        padding-top: 8px;
    }

    .profile-page .profile-actions a {
        flex: 1;
    }

    .profile-page .info-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .profile-page .stats-grid {
        grid-template-columns: 1fr;
    }

    .profile-page .security-card {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile-page .security-card > a {
        width: 100%;
    }
}

@media (max-width: 420px) {
    .profile-page .profile-identity {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile-page .identity-info h1 {
        font-size: 22px;
    }

    .profile-page .cover-icon {
        right: 20px;
        font-size: 75px;
    }
}
</style>

<div class="profile-page">

    <!-- CARTÃO PRINCIPAL DO PERFIL -->
    <section class="profile-hero">

        <div class="profile-cover">
            <div class="cover-brand">
                <small>Plataforma de conexão agrícola</small>
                <strong>AgroLink</strong>
            </div>
            <i class="bi bi-truck cover-icon"></i>
        </div>

        <div class="profile-body">

            <div class="profile-main">

                <div class="profile-identity">

                    <div class="avatar-wrapper">
                        <?php if ($foto): ?>
                            <img
                                src="<?= htmlspecialchars($foto) ?>"
                                alt="Fotografia do utilizador"
                                class="profile-avatar">
                        <?php else: ?>
                            <div class="profile-avatar avatar-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>

                        <form action="index.php?route=perfil_upload_foto"
                              method="POST"
                              enctype="multipart/form-data">

                            <label class="avatar-upload" title="Alterar fotografia">
                                <i class="bi bi-camera-fill"></i>
                                <input type="file"
                                       name="foto"
                                       accept="image/*"
                                       onchange="this.form.submit()">
                            </label>

                        </form>
                    </div>

                    <div class="identity-info">

                        <span class="profile-role">
                            <i class="bi <?= htmlspecialchars($tipoInfo['icon']) ?>"></i>
                            <?= htmlspecialchars($tipoInfo['label']) ?>
                        </span>

                        <h1><?= htmlspecialchars($nome) ?></h1>

                        <p class="profile-subtitle">
                            <i class="bi bi-geo-alt-fill me-1"></i>
                            <?= htmlspecialchars($perfil['regiao'] ?? 'Região não informada') ?>
                        </p>

                    </div>
                </div>

                <div class="profile-actions">

                    <a href="index.php?route=perfil_edit"
                       class="profile-btn profile-btn-primary">
                        <i class="bi bi-pencil-square"></i>
                        Editar perfil
                    </a>

                    <a href="index.php?route=perfil_change_password"
                       class="profile-btn profile-btn-light">
                        <i class="bi bi-shield-lock"></i>
                        Segurança
                    </a>

                </div>

            </div>

            <hr class="profile-divider">

            <!-- INFORMAÇÕES -->
            <div class="row g-4">

                <div class="col-lg-6">
                    <p class="section-label">Informações de contacto</p>

                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-icon icon-green">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="info-content">
                                <small>Endereço de email</small>
                                <strong><?= htmlspecialchars($perfil['email'] ?? 'Não informado') ?></strong>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon icon-blue">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="info-content">
                                <small>Telefone</small>
                                <strong><?= htmlspecialchars($perfil['telefone'] ?? 'Não informado') ?></strong>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <p class="section-label">Informações adicionais</p>

                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-icon icon-orange">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="info-content">
                                <small>Endereço / Região</small>
                                <strong>
                                    <?= htmlspecialchars($perfil['endereco'] ?? $perfil['regiao'] ?? 'Não informado') ?>
                                </strong>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon icon-purple">
                                <i class="bi bi-calendar3"></i>
                            </div>
                            <div class="info-content">
                                <small>Membro desde</small>
                                <strong><?= htmlspecialchars($dataRegisto) ?></strong>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <?php if (!empty($perfil['bio'])): ?>
                <div class="bio-box">
                    <h3><i class="bi bi-person-lines-fill me-2"></i>Sobre mim</h3>
                    <p><?= nl2br(htmlspecialchars($perfil['bio'])) ?></p>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- RESUMO DA ACTIVIDADE -->
    <div class="activity-heading">
        <h2>Resumo da actividade</h2>
        <p>Acompanhe os seus indicadores de participação no AgroLink.</p>
    </div>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-green">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <span class="stat-tag">Actividade</span>
            </div>

            <div class="stat-number"><?= (int) $totalPrincipal ?></div>
            <p class="stat-label"><?= htmlspecialchars($labelPrincipal) ?></p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-blue">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <span class="stat-tag">Concluídos</span>
            </div>

            <div class="stat-number"><?= (int) $totalConcluido ?></div>
            <p class="stat-label"><?= htmlspecialchars($labelConcluido) ?></p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon"
                     style="background:#fff6e5;color:#e6a323;">
                    <i class="bi bi-star-fill"></i>
                </div>
                <span class="stat-tag">Reputação</span>
            </div>

            <div class="stat-number"><?= number_format($reputacao, 1) ?><small style="font-size:13px;color:#a0aaa3;"> / 5.0</small></div>

            <div class="rating-stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi <?= $i <= round($reputacao) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                <?php endfor; ?>
            </div>
        </div>

    </section>

    <!-- SEGURANÇA -->
    <section class="security-card">

        <div class="security-info">
            <div class="info-icon icon-green">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>
                <h3>Segurança da conta</h3>
                <p>Proteja os seus dados e mantenha a sua palavra-passe actualizada.</p>
            </div>
        </div>

        <a href="index.php?route=perfil_change_password"
           class="profile-btn profile-btn-light">
            Alterar palavra-passe
            <i class="bi bi-arrow-right"></i>
        </a>

    </section>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
