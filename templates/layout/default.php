<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des projets</title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake', 'custom']) ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <div class="wrapper">
        <aside class="sidebar">
            <div class="sidebar-top">
                <h3 class="sidebar-title">
                    <a href="<?= $this->Url->build('/') ?>">Gestion des Projets</a>
                </h3>
                <hr>

                <?php 
                $userRole = $this->Identity->isLoggedIn() ? strtolower(trim($this->Identity->get('role'))) : null;

                // Define menu items by role
                $menuItems = [
                    'admin' => [
                        ['icon' => 'fa-house', 'label' => 'Dashboard', 'controller' => 'MainPage', 'action' => 'index'],
                        ['icon' => 'fa-user', 'label' => 'Users', 'controller' => 'Users', 'action' => 'index'],
                        ['icon' => 'fa-people-group', 'label' => 'Personnels', 'controller' => 'Personnels', 'action' => 'index'],
                        ['icon' => 'fa-folder-open', 'label' => 'Projets', 'controller' => 'Projets', 'action' => 'index'],
                        ['icon' => 'fa-wrench', 'label' => 'Fonctions', 'controller' => 'Fonctions', 'action' => 'index'],
                        ['icon' => 'fa-list-check', 'label' => 'GestionProjets', 'controller' => 'GestionProjets', 'action' => 'index'],
                        ['icon' => 'fa-check', 'label' => 'Taches', 'controller' => 'Taches', 'action' => 'index'],
                    ],
                    'user' => [
                        ['icon' => 'fa-house', 'label' => 'Dashboard', 'controller' => 'MainPage', 'action' => 'index'],
                        ['icon' => 'fa-people-group', 'label' => 'Personnels', 'controller' => 'Personnels', 'action' => 'index'],
                        ['icon' => 'fa-folder-open', 'label' => 'Projets', 'controller' => 'Projets', 'action' => 'index'],
                    ]
                ];

                if ($userRole && isset($menuItems[$userRole])): ?>
                    <ul class="sidebar-menu">
                        <?php foreach ($menuItems[$userRole] as $item): ?>
                            <li>
                                <?= $this->Html->link(
                                    "<i class='fa-solid {$item['icon']}'></i> {$item['label']}",
                                    ['controller' => $item['controller'], 'action' => $item['action']],
                                    ['escape' => false]
                                ) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <?php if ($this->Identity->isLoggedIn()): ?>
                <div class="sidebar-bottom">
                    <?= $this->Html->link('<i class="fa-solid fa-arrow-right-from-bracket"></i> Logout', ['controller' => 'Users', 'action' => 'logout'], ['escape' => false]) ?>
                </div>
            <?php endif; ?>
        </aside>

        <main class="main">
            <div class="container">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
        </main>
    </div>
</body>
</html>
