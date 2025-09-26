#!/usr/bin/env python
# -*- coding: utf-8 -*-

"""
Este script crea un acceso directo en la carpeta de inicio de Windows
para ejecutar automáticamente el monitor de archivos en segundo plano.
"""

import os
import sys
import winshell
from win32com.client import Dispatch
from pathlib import Path

def create_startup_shortcut():
    """Crea un acceso directo en la carpeta de inicio de Windows"""
    try:
        # Obtener rutas absolutas
        script_dir = Path(__file__).resolve().parent
        background_script = script_dir / "run_background.pyw"
        
        # Obtener la carpeta de inicio
        startup_folder = Path(winshell.startup())
        
        # Crear el acceso directo
        shortcut_path = startup_folder / "Organizador de Fotos.lnk"
        
        # Crear el objeto de acceso directo
        shell = Dispatch('WScript.Shell')
        shortcut = shell.CreateShortCut(str(shortcut_path))
        
        # Usar pythonw.exe para ejecución sin consola
        pythonw_path = str(Path(sys.executable).parent / 'pythonw.exe')
        
        # Configurar el acceso directo con la ruta completa al script
        shortcut.Targetpath = pythonw_path
        shortcut.Arguments = f'"{str(background_script)}"'
        shortcut.WorkingDirectory = str(script_dir)
        shortcut.IconLocation = f"{sys.executable},0"
        shortcut.Description = "Inicia el organizador de fotos en segundo plano"
        
        # Guardar el acceso directo
        shortcut.save()
        
        # Verificar que el acceso directo se creó correctamente
        if shortcut_path.exists():
            print(f"✅ Acceso directo creado correctamente en: {shortcut_path}")
            print("El organizador de fotos se iniciará automáticamente al iniciar Windows.")
        else:
            print(f"❌ No se pudo verificar la creación del acceso directo en: {shortcut_path}")
        return True
    except Exception as e:
        print(f"❌ Error al crear el acceso directo: {e}")
        print(f"Detalles del error: {type(e).__name__}")
        import traceback
        traceback.print_exc()
        return False

if __name__ == "__main__":
    create_startup_shortcut()
