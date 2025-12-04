from rest_framework import serializers
from .models import PredictionHistory, ChatSession, ChatConsult


class PredictionHistorySerializer(serializers.ModelSerializer):
    class Meta:
        model = PredictionHistory
        fields = '__all__'


class PredictionResponseSerializer(serializers.Serializer):
    prediction_id = serializers.IntegerField(required=False)
    prediction_1 = serializers.CharField()
    confidence_1 = serializers.FloatField()
    prediction_2 = serializers.CharField()
    confidence_2 = serializers.FloatField()
    message = serializers.CharField()


class ChatStartSerializer(serializers.Serializer):
    prediction_id = serializers.IntegerField()


class ChatQuestionSerializer(serializers.Serializer):
    id = serializers.IntegerField()
    disease = serializers.CharField()
    text = serializers.CharField()


class ChatStartResponseSerializer(serializers.Serializer):
    session_id = serializers.IntegerField()
    diseases = serializers.ListField(child=serializers.CharField())
    questions = ChatQuestionSerializer(many=True)
    base_confidences = serializers.ListField(child=serializers.FloatField(), required=False)


class ChatAnswerSerializer(serializers.Serializer):
    session_id = serializers.IntegerField()
    answers = serializers.ListField(child=serializers.ChoiceField(choices=['yes', 'no']))


class ChatResultSerializer(serializers.Serializer):
    completed = serializers.BooleanField()
    final_probabilities = serializers.DictField(child=serializers.FloatField(), required=False)
    top_diagnosis = serializers.CharField(required=False)


class ConsultStartSerializer(serializers.Serializer):
    prediction_id = serializers.IntegerField(required=False)
    triage_session_id = serializers.IntegerField(required=False)
    top_diagnosis = serializers.CharField(required=False)
    final_probabilities = serializers.DictField(child=serializers.FloatField(), required=False)


class ConsultMessageSerializer(serializers.Serializer):
    session_id = serializers.IntegerField()
    message = serializers.CharField()


class ConsultResponseSerializer(serializers.Serializer):
    session_id = serializers.IntegerField()
    reply = serializers.CharField()
    intent = serializers.CharField(required=False)
    detected_disease = serializers.CharField(required=False, allow_blank=True)
    matched_symptoms = serializers.ListField(child=serializers.CharField(), required=False)
    candidate_list = serializers.ListField(child=serializers.CharField(), required=False)
