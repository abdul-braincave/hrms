import sys
from deepface import DeepFace

stored = sys.argv[1]
live = sys.argv[2]

try:
    result = DeepFace.verify(img1_path=stored, img2_path=live, model_name="Facenet")

    if result["verified"]:
        print("match")
    else:
        print("no_match")

except Exception as e:
    print("no_match")
