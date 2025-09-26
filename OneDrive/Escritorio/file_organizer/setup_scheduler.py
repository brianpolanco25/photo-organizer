#!/usr/bin/env python
# -*- coding: utf-8 -*-

import os
import sys
import subprocess
import logging
from pathlib import Path

# Setup logging
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(levelname)s - %(message)s',
    handlers=[
        logging.FileHandler('file_organizer.log'),
        logging.StreamHandler()
    ]
)

logger = logging.getLogger(__name__)

def create_daily_task():
    """Create a Windows scheduled task to run create_daily_folders.py at 7 AM daily"""
    try:
        # Get absolute paths
        script_dir = Path(__file__).resolve().parent
        create_folders_script = script_dir / "create_daily_folders.py"
        python_exe = sys.executable
        
        # Create the task name
        task_name = "PhotoOrganizerDailyFolders"
        
        # Build the command to create the task
        cmd = [
            "schtasks", "/create", "/tn", task_name, "/tr",
            f'"{python_exe}" "{create_folders_script}"',
            "/sc", "daily", "/st", "07:00", "/f"
        ]
        
        # Execute the command
        result = subprocess.run(cmd, capture_output=True, text=True)
        
        if result.returncode == 0:
            logger.info(f"Successfully created scheduled task '{task_name}' to run at 7 AM daily")
            logger.info("Task details: " + result.stdout.strip())
            return True
        else:
            logger.error(f"Failed to create scheduled task: {result.stderr}")
            return False
    except Exception as e:
        logger.error(f"Error creating scheduled task: {e}", exc_info=True)
        return False

def create_startup_task():
    """Create a Windows scheduled task to run monitor_files.py at system startup"""
    try:
        # Get absolute paths
        script_dir = Path(__file__).resolve().parent
        monitor_script = script_dir / "monitor_files.py"
        python_exe = sys.executable
        
        # Create the task name
        task_name = "PhotoOrganizerMonitor"
        
        # Build the command to create the task
        cmd = [
            "schtasks", "/create", "/tn", task_name, "/tr",
            f'"{python_exe}" "{monitor_script}"',
            "/sc", "onstart", "/ru", "System", "/f"
        ]
        
        # Execute the command
        result = subprocess.run(cmd, capture_output=True, text=True)
        
        if result.returncode == 0:
            logger.info(f"Successfully created scheduled task '{task_name}' to run at system startup")
            logger.info("Task details: " + result.stdout.strip())
            return True
        else:
            logger.error(f"Failed to create scheduled task: {result.stderr}")
            return False
    except Exception as e:
        logger.error(f"Error creating scheduled task: {e}", exc_info=True)
        return False

if __name__ == "__main__":
    logger.info("Setting up scheduled tasks for Photo Organizer")
    
    # Create daily folder creation task
    daily_result = create_daily_task()
    
    # Create file monitoring startup task
    startup_result = create_startup_task()
    
    if daily_result and startup_result:
        print("✅ Successfully set up all scheduled tasks!")
        print("   - Daily folder creation will run at 7 AM")
        print("   - File monitoring will start automatically with Windows")
    else:
        print("❌ There were issues setting up the scheduled tasks.")
        print("   Please check the log file for details.")
