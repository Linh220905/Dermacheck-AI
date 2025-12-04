import torch
from torchvision import transforms
from PIL import Image
import timm
import matplotlib.pyplot as plt

# ===== CẤU HÌNH =====
model_path = "best_convnextv2.pth"  # file model đã train
num_classes = 7
class_names = ['Ghe', 'HPV', 'Lupus', 'Me day', 'Nam da', 'Vay nen', 'Zona']

# ===== TIỀN XỬ LÝ =====
transform = transforms.Compose([
    transforms.Resize((224, 224)),
    transforms.ToTensor(),
    transforms.Normalize([0.5, 0.5, 0.5], [0.5, 0.5, 0.5])
])

# ===== LOAD MODEL =====
device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
model = timm.create_model("convnextv2_tiny.fcmae_ft_in22k_in1k", pretrained=False, num_classes=num_classes)
state_dict = torch.load(model_path, map_location=device)
model.load_state_dict(state_dict)
model.to(device)
model.eval()

# ===== HÀM DỰ ĐOÁN + HIỂN THỊ =====
def predict_and_show(image_path):
    img = Image.open(image_path).convert("RGB")
    img_tensor = transform(img).unsqueeze(0).to(device)

    with torch.no_grad():
        outputs = model(img_tensor)
        probs = torch.softmax(outputs, dim=1).cpu().numpy()[0]  # xác suất

    top2_idx = probs.argsort()[-2:][::-1]  # lấy 2 chỉ số xác suất cao nhất
    top2_probs = probs[top2_idx]
    top2_labels = [class_names[i] for i in top2_idx]

    # Kiểm tra ngưỡng xác suất
    if top2_probs[0] < 0.3:
        title = "Không xác định"
    else:
        title = f"{top2_labels[0]} ({top2_probs[0]*100:.1f}%), {top2_labels[1]} ({top2_probs[1]*100:.1f}%)"

    plt.imshow(img)
    plt.title(f"Dự đoán: {title}", fontsize=14, color='red')
    plt.axis("off")
    plt.show()

# ===== TEST =====
image_path =  "/content/drive/MyDrive/Nghiên cứu khoa học/Dataset/nấm da (hắc lào)/IMG_4163.JPG"  # thay bằng đường dẫn ảnh
predict_and_show(image_path)
