#!/usr/bin/env python
# -*- coding: utf-8 -*-

import os
import datetime
import logging
from pathlib import Path
import configparser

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

def load_config():
    """Load configuration from config.ini file"""
    config = configparser.ConfigParser()
    config_path = Path(__file__).parent / 'config.ini'
    
    if not config_path.exists():
        # Create default config if it doesn't exist
        config['FOLDERS'] = {
            'base_dir': str(Path(__file__).parent / 'organized_photos'),
            'sizes': '1.5x2.25,2x2'
        }
        
        with open(config_path, 'w') as f:
            config.write(f)
        
        logger.info(f"Created default config file at {config_path}")
    
    config.read(config_path)
    return config

def create_daily_folders():
    """Create a folder with today's date and subfolders for different photo sizes"""
    config = load_config()
    base_dir = Path(config['FOLDERS']['base_dir'])
    sizes = config['FOLDERS']['sizes'].split(',')
    
    # Create base directory if it doesn't exist
    if not base_dir.exists():
        base_dir.mkdir(parents=True)
        logger.info(f"Created base directory: {base_dir}")
    
    # Get today's date in YYYY-MM-DD format
    today = datetime.datetime.now().strftime('%Y-%m-%d')
    daily_dir = base_dir / today
    
    # Create daily directory if it doesn't exist
    if not daily_dir.exists():
        daily_dir.mkdir()
        logger.info(f"Created daily directory: {daily_dir}")
    else:
        logger.info(f"Daily directory already exists: {daily_dir}")
        
    # Always create size subdirectories if they don't exist
    for size in sizes:
        size_dir = daily_dir / f"{size.replace('x', 'X')}"
        if not size_dir.exists():
            size_dir.mkdir()
            logger.info(f"Created size directory: {size_dir}")
        else:
            logger.info(f"Size directory already exists: {size_dir}")
    
    return daily_dir

if __name__ == "__main__":
    try:
        logger.info("Starting daily folder creation")
        daily_folder = create_daily_folders()
        logger.info(f"Successfully created daily folders at {daily_folder}")
    except Exception as e:
        logger.error(f"Error creating daily folders: {e}", exc_info=True)
