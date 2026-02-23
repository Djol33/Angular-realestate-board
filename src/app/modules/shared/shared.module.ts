import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';

import { FormsModule } from '@angular/forms';
import { ReactiveFormsModule } from '@angular/forms';
import { HttpClientModule } from '@angular/common/http';
import { HeaderComponent } from '../../components/util/header/header.component';
import { FooterComponent } from '../../components/util/footer/footer.component';
import { PreviewImagesComponent } from '../../components/preview-images/preview-images.component';
import { RealEstateCardComponent } from '../../components/real-estate-card/real-estate-card.component';
 
import {RouterModule } from '@angular/router';
 @NgModule({
  declarations: [
    HeaderComponent,
    FooterComponent,
        PreviewImagesComponent,
         RealEstateCardComponent,
  ],
  imports: [
    CommonModule,    FormsModule,
 
 
 
     HttpClientModule,
     RouterModule,
     ReactiveFormsModule
 
  ],
  exports: [    HeaderComponent,
    FooterComponent,
        PreviewImagesComponent,
         RealEstateCardComponent,
     HttpClientModule,
     RouterModule,
     ReactiveFormsModule,
     CommonModule,    
    FormsModule,    
    ReactiveFormsModule,
    RouterModule
    
    ]
})
export class SharedModule { }
