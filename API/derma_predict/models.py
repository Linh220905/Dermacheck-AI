from django.db import models
from django.utils import timezone


class PredictionHistory(models.Model):
    image = models.ImageField(upload_to='predictions/')
    prediction_1 = models.CharField(max_length=100)
    confidence_1 = models.FloatField()
    prediction_2 = models.CharField(max_length=100)
    confidence_2 = models.FloatField()
    created_at = models.DateTimeField(default=timezone.now)

    def __str__(self):
        return f"{self.prediction_1} ({self.confidence_1:.2f}%) - {timezone.localtime(self.created_at).strftime('%Y-%m-%d %H:%M')}"

    class Meta:
        ordering = ['-created_at']


class ChatSession(models.Model):
    """Stores a chatbot triage session tied to a prediction history and maintains Q&A state."""
    created_at = models.DateTimeField(default=timezone.now)
    prediction = models.ForeignKey(PredictionHistory, on_delete=models.CASCADE, related_name='chat_sessions')
    diseases = models.JSONField(default=list)  # e.g. ['Lupus', 'Nấm da']
    base_confidences = models.JSONField(default=list)  # e.g. [0.72, 0.18] (0-1 scale)
    questions = models.JSONField(default=list)  # list of {id, disease, text}
    answers = models.JSONField(default=list)    # list of {id, answer: 'yes'|'no'}
    completed = models.BooleanField(default=False)
    final_probabilities = models.JSONField(null=True, blank=True)  # e.g. {'Lupus':0.83,'Nấm da':0.17}

    def __str__(self):
        return f"ChatSession #{self.id} for prediction {self.prediction_id}"


class ChatConsult(models.Model):
    """Stores 1:1 consultation chat after final diagnosis."""
    created_at = models.DateTimeField(default=timezone.now)
    prediction = models.ForeignKey(PredictionHistory, on_delete=models.CASCADE, related_name='consultations', null=True)
    triage_session = models.ForeignKey(ChatSession, on_delete=models.SET_NULL, related_name='consultations', null=True, blank=True)
    top_diagnosis = models.CharField(max_length=100)
    symptoms = models.JSONField(default=list)  # characteristic symptoms list
    messages = models.JSONField(default=list)  # [{role:'system'|'user'|'assistant', content:str}]

    def __str__(self):
        return f"ChatConsult #{self.id} - {self.top_diagnosis}"