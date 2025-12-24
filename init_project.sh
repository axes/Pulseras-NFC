#!/bin/bash

# ============================================
# Proyecto: Pulseras NFC (Prototipo MVC PHP)
# Paso 1: Crear estructura base del proyecto
# ============================================

PROJECT_NAME="pulseras-nfc"

echo "📦 Creando proyecto: $PROJECT_NAME"
mkdir -p $PROJECT_NAME
cd $PROJECT_NAME || exit 1

# -------------------------
# App
# -------------------------
mkdir -p app/{config,core,controllers,models,views}

# Config
touch app/config/config.php
touch app/config/database.php

# Core
touch app/core/Router.php
touch app/core/Controller.php
touch app/core/View.php
touch app/core/Auth.php
touch app/core/Helpers.php

# Controllers
touch app/controllers/AuthController.php
touch app/controllers/DashboardController.php
touch app/controllers/FichaController.php
touch app/controllers/PublicController.php
touch app/controllers/ReporteController.php
touch app/controllers/TiendaController.php
touch app/controllers/PreRegistroController.php

# Models
touch app/models/FichaModel.php
touch app/models/VisitLogModel.php
touch app/models/ReportModel.php
touch app/models/PreRegistroModel.php

# Views
mkdir -p app/views/{layouts,auth,dashboard,fichas,reportes,public,tienda,preregistro}

touch app/views/layouts/main.php

touch app/views/auth/login.php

touch app/views/dashboard/index.php

touch app/views/fichas/index.php
touch app/views/fichas/create.php
touch app/views/fichas/edit.php
touch app/views/fichas/show.php

touch app/views/reportes/index.php

touch app/views/public/show.php

touch app/views/tienda/index.php

touch app/views/preregistro/form.php

# -------------------------
# Public (Front Controller)
# -------------------------
mkdir -p public/{assets,storage}
touch public/index.php
touch public/.htaccess

# Assets (solo carpetas, usaremos CDN)
mkdir -p public/assets/{css,js}

# -------------------------
# Storage
# -------------------------
mkdir -p storage
touch storage/.gitkeep

# -------------------------
# Scripts
# -------------------------
mkdir -p scripts
touch scripts/seed_dummy.php

# -------------------------
# Docs
# -------------------------
touch README.md
touch .gitignore

# -------------------------
# Gitkeep donde sea necesario
# -------------------------
touch app/views/.gitkeep
touch app/controllers/.gitkeep
touch app/models/.gitkeep
touch app/core/.gitkeep

echo "✅ Estructura creada correctamente"
echo "➡️ Siguiente paso: composer + CDN + MySQL"
