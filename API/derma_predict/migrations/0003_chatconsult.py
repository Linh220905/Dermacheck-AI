from django.db import migrations, models
import django.db.models.deletion
import django.utils.timezone


class Migration(migrations.Migration):

    dependencies = [
        ('derma_predict', '0002_chatsession'),
    ]

    operations = [
        migrations.CreateModel(
            name='ChatConsult',
            fields=[
                ('id', models.AutoField(auto_created=True, primary_key=True, serialize=False, verbose_name='ID')),
                ('created_at', models.DateTimeField(default=django.utils.timezone.now)),
                ('top_diagnosis', models.CharField(max_length=100)),
                ('symptoms', models.JSONField(default=list)),
                ('messages', models.JSONField(default=list)),
                ('prediction', models.ForeignKey(null=True, on_delete=django.db.models.deletion.CASCADE, related_name='consultations', to='derma_predict.predictionhistory')),
                ('triage_session', models.ForeignKey(blank=True, null=True, on_delete=django.db.models.deletion.SET_NULL, related_name='consultations', to='derma_predict.chatsession')),
            ],
        ),
    ]

