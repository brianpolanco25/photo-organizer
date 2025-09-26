#!/usr/bin/env python
# -*- coding: utf-8 -*-

import os
import time
import shutil
import logging
from pathlib import Path
import configparser
from watchdog.observers import Observer
from watchdog.events import FileSystemEventHandler
from PIL import Image
import datetime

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
            'watch_dir': str(Path(__file__).parent / 'incoming_photos'),
            'sizes': '1.5x2.25,2x2'
        }
        
        with open(config_path, 'w') as f:
            config.write(f)
        
        logger.info(f"Created default config file at {config_path}")
    
    config.read(config_path)
    return config

def get_image_size_inches(image_path):
    """Get the size of an image in inches"""
    try:
        with Image.open(image_path) as img:
            # Get image size in pixels
            width_px, height_px = img.size
            
            # Get DPI (dots per inch)
            try:
                dpi_x, dpi_y = img.info.get('dpi', (96, 96))
            except:
                # Default to 96 DPI if not available
                dpi_x, dpi_y = 96, 96
            
            # Calculate size in inches
            width_in = width_px / dpi_x
            height_in = height_px / dpi_y
            
            # Round to 2 decimal places
            width_in = round(width_in, 2)
            height_in = round(height_in, 2)
            
            return width_in, height_in
    except Exception as e:
        logger.error(f"Error getting image size: {e}")
        return None, None

def find_matching_size_folder(image_size, size_folders):
    """Find the closest matching size folder for the image"""
    width_in, height_in = image_size
    
    # Try to find exact match first
    for size_str, folder in size_folders.items():
        size_parts = size_str.split('x')
        folder_width = float(size_parts[0])
        folder_height = float(size_parts[1])
        
        # Check if dimensions match (in either orientation)
        if (abs(width_in - folder_width) < 0.1 and abs(height_in - folder_height) < 0.1) or \
           (abs(width_in - folder_height) < 0.1 and abs(height_in - folder_width) < 0.1):
            return folder
    
    # If no exact match, return None
    return None

def get_today_folder(base_dir):
    """Get today's folder path"""
    today = datetime.datetime.now().strftime('%Y-%m-%d')
    return base_dir / today

def get_size_folders(config):
    """Get a dictionary of size folders"""
    base_dir = Path(config['FOLDERS']['base_dir'])
    today_dir = get_today_folder(base_dir)
    sizes = config['FOLDERS']['sizes'].split(',')
    
    size_folders = {}
    for size in sizes:
        folder_name = f"{size.replace('x', 'X')}"
        size_folders[size] = today_dir / folder_name
    
    return size_folders

class PhotoHandler(FileSystemEventHandler):
    def __init__(self, config):
        self.config = config
        self.base_dir = Path(config['FOLDERS']['base_dir'])
        self.watch_dir = Path(config['FOLDERS']['watch_dir'])
        
        # Create watch directory if it doesn't exist
        if not self.watch_dir.exists():
            self.watch_dir.mkdir(parents=True)
            logger.info(f"Created watch directory: {self.watch_dir}")
    
    def on_created(self, event):
        """Handle file creation events"""
        if event.is_directory:
            return
        
        file_path = Path(event.src_path)
        
        # Check if it's an image file
        if file_path.suffix.lower() not in ['.jpg', '.jpeg', '.png', '.gif', '.bmp']:
            return
        
        logger.info(f"New image detected: {file_path}")
        
        # Wait a moment to ensure the file is completely written
        time.sleep(1)
        
        try:
            # Get image size
            image_size = get_image_size_inches(file_path)
            if not image_size[0]:
                logger.error(f"Could not determine size of {file_path}")
                return
            
            logger.info(f"Image size: {image_size[0]}in x {image_size[1]}in")
            
            # Get size folders
            size_folders = get_size_folders(self.config)
            
            # Find matching folder
            target_folder = find_matching_size_folder(image_size, size_folders)
            
            if target_folder:
                # Create target folder if it doesn't exist
                if not target_folder.exists():
                    target_folder.mkdir(parents=True)
                
                # Move file to target folder
                target_path = target_folder / file_path.name
                shutil.move(str(file_path), str(target_path))
                logger.info(f"Moved {file_path.name} to {target_path}")
            else:
                logger.warning(f"No matching size folder found for {file_path.name} ({image_size[0]}in x {image_size[1]}in)")
        except Exception as e:
            logger.error(f"Error processing {file_path}: {e}", exc_info=True)

def start_monitoring():
    """Start monitoring for new files"""
    config = load_config()
    watch_dir = Path(config['FOLDERS']['watch_dir'])
    
    # Create watch directory if it doesn't exist
    if not watch_dir.exists():
        watch_dir.mkdir(parents=True)
        logger.info(f"Created watch directory: {watch_dir}")
    
    event_handler = PhotoHandler(config)
    observer = Observer()
    observer.schedule(event_handler, str(watch_dir), recursive=False)
    observer.start()
    
    logger.info(f"Started monitoring {watch_dir}")
    
    try:
        while True:
            time.sleep(1)
    except KeyboardInterrupt:
        observer.stop()
    
    observer.join()

if __name__ == "__main__":
    try:
        logger.info("Starting file monitoring")
        start_monitoring()
    except Exception as e:
        logger.error(f"Error in file monitoring: {e}", exc_info=True)
