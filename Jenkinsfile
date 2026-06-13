pipeline {
    agent any

    stages {
        stage('Checkout') {
            steps {
                // Ganti URL ini dengan URL repositori GitHub Anda
                git branch: 'main', url: ''https://github.com/firawan22/php-sederhana.git''
            }
        }

        stage('Install Dependencies') {
            steps {
                // Jalankan Composer install
                sh 'composer install --no-interaction --prefer-dist'
            }
        }

        stage('Run Unit Test') {
            steps {
                // Jalankan PHPUnit dari vendor
                sh './vendor/bin/phpunit tests'
            }
        }

        stage('Deploy') {
            steps {
                // Hapus container lama jika ada
                sh 'docker rm -f php-app-container || true'
                sh 'docker build -t lokal-php-app .'
                sh 'docker run -d -p 8081:80 --name php-app-container lokal-php-app'
            }
        }
    }

    post {
        success {
            echo 'Pipeline selesai dengan sukses.'
        }
        failure {
            echo 'Pipeline gagal. Periksa log Jenkins untuk detail.'
        }
    }
}