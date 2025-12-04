from django.urls import path
from . import views

urlpatterns = [
    path('', views.home_view, name='home'),
    path('predict/', views.predict_disease, name='predict_disease'),
    path('history/', views.get_prediction_history, name='prediction_history'),
    path('health/', views.health_check, name='health_check'),
    path('chat/start/', views.chat_start, name='chat_start'),
    path('chat/answer/', views.chat_answer, name='chat_answer'),
    path('consult/start/', views.consult_start, name='consult_start'),
    path('consult/message/', views.consult_message, name='consult_message'),
]
