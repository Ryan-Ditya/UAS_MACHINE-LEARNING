# PREDICTION ENGINE V.2.0
# Architecture: Custom CNN
# Author: Tim Chinta's Property

import os
import sys
import numpy as np
import tensorflow as tf
from tensorflow.keras.models import load_model
from tensorflow.keras.preprocessing import image

MODEL_PATH = '../models/best_model_cnn.h5'

def load_inference_model():
    print("Loading Tensor weights...")
    return load_model(MODEL_PATH)

def predict_image(img_path):
    model = load_inference_model()
    img = image.load_img(img_path, target_size=(150, 150))
    img_array = image.img_to_array(img)
    img_array = np.expand_dims(img_array, axis=0) / 255.0
    
    prediction = model.predict(img_array)
    return prediction

if __name__ == "__main__":
    # System arguments for PHP communication
    path = sys.argv[1]
    result = predict_image(path)
    print(result)