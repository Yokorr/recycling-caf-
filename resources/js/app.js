import './bootstrap';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import frLocale from '@fullcalendar/core/locales/fr'; // Pour tout avoir en français

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    if (calendarEl) {
        const calendar = new Calendar(calendarEl, {
            plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
            initialView: 'timeGridWeek', // Vue par semaine avec les heures par défaut
            locales: [frLocale],
            locale: 'fr',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            slotMinTime: '08:00:00', // Heure d'ouverture du café (à ajuster)
            slotMaxTime: '20:00:00', // Heure de fermeture
            allDaySlot: false, // Désactive la case "Toute la journée"
            expandRows: true, // Étire le calendrier pour un beau rendu visuel
            
            // Événement au clic sur une case du calendrier
            dateClick: function(info) {
                // 1. On formate la date pour Laravel (ex: 2026-05-04 10:30:00)
                let dateChoisie = info.dateStr.substring(0, 19).replace('T', ' ');
                
                // 2. On injecte cette date dans le champ caché du formulaire
                document.getElementById('date_heure_debut').value = dateChoisie;
                
                // 3. On affiche la fenêtre modale
                document.getElementById('reservationModal').classList.remove('hidden');
            },
            
            // C'est ici que l'on chargera les animations et disponibilités depuis Laravel plus tard
            events: [] 
        });

        calendar.render();
    }      
});

// Script pour fermer la modale
    document.addEventListener('DOMContentLoaded', function() {
        const btnFermer = document.getElementById('closeModal');
        const modale = document.getElementById('reservationModal');

        if(btnFermer && modale) {
            btnFermer.addEventListener('click', function() {
                modale.classList.add('hidden');
            });
        }
    });