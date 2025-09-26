#!/usr/bin/env python
# -*- coding: utf-8 -*-

import os
import sys
import argparse
import logging
import threading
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

def run_create_daily_folders():
    """Run the create_daily_folders script"""
    try:
        from create_daily_folders import create_daily_folders
        daily_folder = create_daily_folders()
        logger.info(f"Created daily folders at {daily_folder}")
        return True
    except Exception as e:
        logger.error(f"Error creating daily folders: {e}", exc_info=True)
        return False

def run_monitor_files():
    """Run the file monitoring script"""
    try:
        from monitor_files import start_monitoring
        start_monitoring()
        return True
    except Exception as e:
        logger.error(f"Error starting file monitoring: {e}", exc_info=True)
        return False

def run_setup_scheduler():
    """Run the scheduler setup script"""
    try:
        from setup_scheduler import create_daily_task, create_startup_task
        daily_result = create_daily_task()
        startup_result = create_startup_task()
        
        if daily_result and startup_result:
            logger.info("Successfully set up all scheduled tasks")
            return True
        else:
            logger.error("Failed to set up one or more scheduled tasks")
            return False
    except Exception as e:
        logger.error(f"Error setting up scheduler: {e}", exc_info=True)
        return False

def main():
    """Main entry point"""
    parser = argparse.ArgumentParser(description='Photo Organizer')
    parser.add_argument('--create-folders', action='store_true', help='Create daily folders')
    parser.add_argument('--monitor', action='store_true', help='Start file monitoring')
    parser.add_argument('--setup-scheduler', action='store_true', help='Set up Windows scheduled tasks')
    parser.add_argument('--all', action='store_true', help='Run all tasks')
    
    args = parser.parse_args()
    
    # If no arguments provided, show help
    if len(sys.argv) == 1:
        parser.print_help()
        return
    
    # Run selected tasks
    if args.all or args.create_folders:
        run_create_daily_folders()
    
    if args.all or args.setup_scheduler:
        run_setup_scheduler()
    
    if args.all or args.monitor:
        run_monitor_files()

if __name__ == "__main__":
    main()
