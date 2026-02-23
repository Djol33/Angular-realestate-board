import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { RealEstate } from 'src/app/enum/real-estate';

interface ApiResponse {
  success: boolean;
  message: string;
  data?: any;
  errors?: string[];
}


@Injectable({
  providedIn: 'root'
})

export class RealEstateService {

  
    constructor(private http : HttpClient) { }

    async getAllCities(){
        return this.http.get<Observable<any>>('http://localhost/cities');
    }
    async getType(){
        return this.http.get('http://localhost/tip-objekta');
    }
    async getAllRealEstates(filters: {[key: string] : any}){
      
       let params = new HttpParams();


  Object.keys(filters).forEach(key => {
      params = params.set(key, (filters[key]));
    
  });

    return this.http.get('http://localhost/realestate', { params });
  }
   async createRealEstate(data: any) {
    return this.http.post<any>("http://localhost/realestate", data);
  }
  async postImages(data: any,images: {location: string, id_post: string, alt: string}) {
    return this.http.post<any>(`http://localhost/realestate/${data}/images`, images);
  }
    async getRealEstateById(id: string) {
      return this.http.get<any>(`http://localhost/realestatee/${id}`);
    }

        async getRealEstateImageById(id: string|number) {
      return this.http.get<any>(`http://localhost/realestate/${id}/images`);
    }
    async deleteRealEstateById(id: string|number) {
      return this.http.delete<any>(`http://localhost/realestate/${id}`);
    }
        async updateRealEstateById(id: string|number, payload: any) {
      return this.http.put<any>(`http://localhost/realestate/${id}`, payload);
    }
    deleteRealEstateImageById(idRealEstate: number, idImage: number) {
      return this.http.delete<any>(`http://localhost/realestate/${idRealEstate}/images/${idImage}`);
    }
  getRealEstateByOwner(ownerId: number): Observable<ApiResponse> {
    return this.http.get<ApiResponse>(`http://localhost/realestate/owner/${ownerId}`);
  }
    
      }

 
