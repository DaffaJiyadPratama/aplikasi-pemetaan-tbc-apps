from flask import Flask, request, jsonify
from flask_cors import CORS
from sklearn.neighbors import KernelDensity
import numpy as np
import pandas as pd

app = Flask(__name__)
CORS(app)  # Ini mengizinkan semua origin (termasuk dari Laravel)

@app.route('/kde', methods=['POST'])
def kde():
    data = request.get_json()

    print("Received data:", data)
    coords = np.array(data['data'])

    # Bandwidth KDE bisa disesuaikan
    kde = KernelDensity(bandwidth=0.01, kernel='gaussian')
    kde.fit(coords)

    scores = kde.score_samples(coords)
    densities = np.exp(scores)

    result = [
        [lat, lng, float(round(densities[i], 6))]
        for i, (lat, lng) in enumerate(coords)
        ]

    return jsonify(result)

if __name__ == '__main__':
    app.run(port=5000)
