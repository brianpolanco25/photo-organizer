@echo off
echo Iniciando Organizador de Fotos...
cd /d "%~dp0"
start "" pythonw.exe run_background.pyw
echo Organizador de Fotos iniciado en segundo plano.
