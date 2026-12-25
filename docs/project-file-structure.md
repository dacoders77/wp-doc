---
title: "10. Project file structure"
section: Developer manual
order: 130
summary: Root, compose, maintain, var and wordpress directories.
---

```text
myproject/
├── myapp1/
│   ├── migrations
│   ├── templates/
│   ├── tests/
│   │   ├── __init__.py
│   │   ├── test_models.py
│   │   ├── test_views.py
│   │   ├── test_forms.py
│   │   ├── test_serializers.py
│   │   ├── test_urls.py
│   │   └── factories.py  # Optional: Use for factory objects (e.g., Factory Boy)
│   ├── admin.py
│   ├── apps.py
│   ├── models.py
│   ├── views.py
│   ├── urls.py
│   └── ...
├── myapp2/
│   ├── tests/
│   │   ├── __init__.py
│   │   ├── test_tasks.py  # Example for testing Celery tasks
│   │   └── ...
├── myproject/
│   ├── settings.py
│   ├── urls.py
│   ├── wsgi.py
│   └── ...
├── manage.py
├── requirements.txt
├── pytest.ini  # For pytest configurations (if using pytest)
└── conftest.py  # Shared fixtures for pytest (if using pytest)
```

## 10.1 Root

Contains the main executable files of the project which allow the administrator to manage and make backups. Environment settings filed and their blueprints.

.env.dist is a source file for .env and contains basic settings of the project.  
Variables that look like “MYSQL_DUMP=dump.sql.gz” will not be offered for user input during the installation dialog. Only variables that look like “GH_TOKEN=” will be prompted for input.  
Comment text after # will be used as text output to the screen.

backup  
cleanup  
restore  
cleanup  
docker-compose.yml is docker stack startup file.

## 10.1 Compose

Contains subfolders for each container where all set-up files and docker entry points are located

### 10.1.1 Wp-apache

Where wordpress is running  
This is the official WordPress container

### 10.1.1 Wp-mysql

Database

### 10.1.1 Wp-wrapper

Where backups are running

## 10.1 Maintain

dump-backup.sh  
dump-prepare.sh  
dump-restore.sh  
env.sh  
functions.sh  
mail-check.sh  
mail-config.sh  
uploads-backup.sh  
uploads-prepare.sh  
uploads-restore.sh

## 10.1 Var

System directory

## 10.1 Wordpress

Generic wordpress directory which standard installation files
