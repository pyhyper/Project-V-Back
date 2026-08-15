from PIL import Image, ImageDraw
import os
import glob

# Images to process
# exclude the user provided ones
directory = "c:/Users/admin/Downloads/lich tap ca nhan"
images = [
    "img_bench_press.png",
    "img_chest_supported_row.png",
    "img_incline_press.png",
    "img_lat_pulldown.png",
    "img_neutral_pulldown.png",
    "img_one_arm_row.png",
    "img_rear_delt.png",
    "img_row.png",
    "img_straight_arm_pulldown.png",
    "img_triceps_pushdown.png"
]

for img_name in images:
    img_path = os.path.join(directory, img_name)
    if os.path.exists(img_path):
        try:
            img = Image.open(img_path)
            width, height = img.size
            
            # The watermark is usually in the bottom right corner.
            # We'll draw a white rectangle over the bottom right 100x100 pixels.
            draw = ImageDraw.Draw(img)
            # The background of generated images is white (255, 255, 255)
            draw.rectangle(
                [width - 150, height - 150, width, height],
                fill=(255, 255, 255)
            )
            
            img.save(img_path)
            print(f"Removed watermark from {img_name}")
        except Exception as e:
            print(f"Error processing {img_name}: {e}")
